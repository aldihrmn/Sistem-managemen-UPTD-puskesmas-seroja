<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Concerns\ResolvesEmployee;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\EmployeeSchedule;
use App\Models\ScheduleRequest;
use App\Models\Shift;
use App\Services\ActivityLogger;
use App\Services\Notifier;
use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ScheduleRequestController extends Controller
{
    use ResolvesEmployee;

    public function index()
    {
        return view('pegawai.schedule-requests.index', [
            'requests' => ScheduleRequest::with([
                    'schedule',
                    'targetEmployee',
                    'processor',
                    'items',
                ])
                ->where('employee_id', $this->me()->id)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        $me = $this->me();

        $upcoming = fn () => EmployeeSchedule::with('employee')
            ->where('status', 'aktif')
            ->whereDate('work_date', '>=', today())
            ->whereDate('work_date', '<=', today()->addMonth())
            ->orderBy('work_date')
            ->orderBy('start_time');

        return view('pegawai.schedule-requests.create', [
            'mySchedules' => $upcoming()
                ->where('employee_id', $me->id)
                ->get(),

            'otherSchedules' => $upcoming()
                ->where('employee_id', '!=', $me->id)
                ->whereHas('employee', fn ($e) => $e
                    ->where('is_active', true)
                    ->when(
                        $me->department_id,
                        fn ($q) => $q->where(
                            'department_id',
                            $me->department_id
                        )
                    )
                )
                ->get(),

            'shifts' => Shift::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'departments' => Department::where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $me = $this->me();

        $maxDate = today()->addMonth()->toDateString();

        $type = $request->validate([
            'type' => ['required', 'in:ubah,minta,tukar,batal'],
        ])['type'];

        $baseRules = [
            'reason' => ['required', 'string', 'max:1000'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN JADWAL BULANAN
        |--------------------------------------------------------------------------
        */

        // request_month juga digunakan sebagai penanda formulir bulanan.
        if (
            $type === 'minta'
            && (
                $request->has('request_month')
                || $request->has('items')
            )
        ) {
            $validated = $request->validate([
                'request_month' => [
                    'required',
                    'date_format:Y-m',
                ],
                'items' => [
                    'required',
                    'array',
                    'min:1',
                ],
                'reason' => $baseRules['reason'],
                'attachment' => $baseRules['attachment'],
            ], [
                'request_month.required' =>
                    'Pilih bulan pengajuan.',
                'items.required' =>
                    'Data jadwal belum tersedia.',
                'items.min' =>
                    'Pilih minimal satu tanggal.',
                'reason.required' =>
                    'Alasan pengajuan wajib diisi.',
            ]);

            $items = $validated['items'];
            $selectedItems = [];

            foreach ($items as $date => $item) {

                // Lewati tanggal yang tidak dipilih.
                if (
                    !isset($item['selected'])
                    || $item['selected'] != '1'
                ) {
                    continue;
                }

                // Validasi format tanggal.
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    throw ValidationException::withMessages([
                        'items' => 'Format tanggal jadwal tidak valid.',
                    ]);
                }

                try {
                    $dateObject = Carbon::createFromFormat(
                        '!Y-m-d',
                        $date
                    );
                } catch (\Throwable $e) {
                    throw ValidationException::withMessages([
                        'items' => 'Tanggal jadwal tidak valid.',
                    ]);
                }

                if (
                    !$dateObject
                    || $dateObject->format('Y-m-d') !== $date
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Tanggal jadwal tidak valid.',
                    ]);
                }

                // Pastikan tanggal sesuai bulan pengajuan.
                if (
                    $dateObject->format('Y-m')
                    !== $validated['request_month']
                ) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Tanggal tidak sesuai dengan bulan yang dipilih.',
                    ]);
                }

                // Batas tanggal pengajuan.
                if (
                    $dateObject->toDateString()
                    < today()->toDateString()
                    || $dateObject->toDateString() > $maxDate
                ) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Tanggal jadwal harus mulai hari ini dan maksimal satu bulan ke depan.',
                    ]);
                }

                // Validasi unit pelayanan.
                $departmentId = $item['department_id'] ?? null;

                if (
                    !$departmentId
                    || !Department::where('id', $departmentId)
                        ->where('is_active', true)
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        "items.$date.department_id" =>
                            'Unit pelayanan tidak valid.',
                    ]);
                }

                $selectedItems[] = [
                    'requested_date' => $date,
                    'department_id' => $departmentId,
                    'shift_id' => null,
                    'requested_start' => null,
                    'requested_end' => null,
                    'crosses_midnight' => false,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            if (empty($selectedItems)) {
                throw ValidationException::withMessages([
                    'items' =>
                        'Pilih minimal satu tanggal untuk diajukan.',
                ]);
            }

            // Cegah pengajuan bulan yang sama masih menunggu.
            $existing = ScheduleRequest::where('employee_id', $me->id)
                ->where('type', 'minta')
                ->where('status', 'menunggu')
                ->whereHas('items', function ($query) use ($validated) {
                    $query->whereYear(
                        'requested_date',
                        substr($validated['request_month'], 0, 4)
                    )->whereMonth(
                        'requested_date',
                        substr($validated['request_month'], 5, 2)
                    );
                })
                ->exists();

            if ($existing) {
                return redirect()
                    ->route('pegawai.schedule-requests.index')
                    ->with(
                        'error',
                        'Anda masih memiliki pengajuan jadwal bulanan yang menunggu persetujuan admin untuk bulan tersebut.'
                    );
            }

            $path = $request->hasFile('attachment')
                ? $request->file('attachment')->store(
                    'attachments',
                    'local'
                )
                : null;

            // Simpan pengajuan utama dan seluruh rincian tanggal.
            $r = DB::transaction(function () use (
                $me,
                $validated,
                $selectedItems,
                $path
            ) {
                $parent = ScheduleRequest::create([
                    'employee_id' => $me->id,
                    'type' => 'minta',
                    'schedule_id' => null,
                    'target_schedule_id' => null,
                    'target_employee_id' => null,
                    'requested_date' => null,
                    'requested_start' => null,
                    'requested_end' => null,
                    'requested_shift_id' => null,
                    'reason' => $validated['reason'],
                    'attachment' => $path,
                    'status' => 'menunggu',
                    'before_snapshot' => null,
                ]);

                foreach ($selectedItems as $item) {
                    $parent->items()->create($item);
                }

                return $parent;
            });

            // Notifikasi pegawai.
            Notifier::toEmployee(
                $me,
                'Pengajuan jadwal bulanan diterima',
                'Pengajuan jadwal bulanan Anda telah diterima dan menunggu persetujuan admin.',
                route('pegawai.schedule-requests.index')
            );

            // Notifikasi admin.
            Notifier::toAdmins(
                'Pengajuan jadwal bulanan baru',
                "{$me->full_name} mengajukan jadwal bulanan.",
                route('admin.schedule-requests.show', $r)
            );

            ActivityLogger::log(
                'schedule_request.monthly_created',
                "Pegawai mengajukan jadwal bulanan #{$r->id}",
                $r
            );

            // Redirect langsung ke DAFTAR pengajuan pegawai.
            return redirect()->route(
                'pegawai.schedule-requests.index'
            )->with(
                'success',
                'Pengajuan jadwal bulanan berhasil dikirim.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN LAMA: UBAH, MINTA SATU TANGGAL, TUKAR, BATAL
        |--------------------------------------------------------------------------
        */

        $rules = $baseRules;

        $own = fn ($id) => EmployeeSchedule::where('id', $id)
            ->where('employee_id', $me->id)
            ->where('status', 'aktif')
            ->whereDate('work_date', '>=', today())
            ->whereDate('work_date', '<=', $maxDate)
            ->exists();

        $dateRules = [
            'required',
            'date',
            'after_or_equal:today',
            'before_or_equal:'.$maxDate,
        ];

        match ($type) {
            'ubah' => $rules += [
                'schedule_id' => ['required', 'integer'],
                'requested_date' => $dateRules,
                'requested_start' => ['required', 'date_format:H:i'],
                'requested_end' => [
                    'required',
                    'date_format:H:i',
                    'after:requested_start',
                ],
                'requested_shift_id' => [
                    'nullable',
                    'exists:shifts,id',
                ],
            ],

            'minta' => $rules += [
                'requested_date' => $dateRules,
                'requested_start' => ['required', 'date_format:H:i'],
                'requested_end' => [
                    'required',
                    'date_format:H:i',
                    'after:requested_start',
                ],
                'requested_shift_id' => [
                    'nullable',
                    'exists:shifts,id',
                ],
            ],

            'tukar' => $rules += [
                'schedule_id' => ['required', 'integer'],
                'target_schedule_id' => ['required', 'integer'],
            ],

            'batal' => $rules += [
                'schedule_id' => ['required', 'integer'],
            ],
        };

        $d = $request->validate($rules, [
            'reason.required' => 'Alasan pengajuan wajib diisi.',
            'schedule_id.required' => 'Pilih jadwal Anda.',
            'requested_end.after' =>
                'Jam selesai harus lebih akhir dari jam mulai.',
            'target_schedule_id.required' =>
                'Pilih jadwal pegawai lain yang akan ditukar.',
            'requested_date.after_or_equal' =>
                'Tanggal tidak boleh sebelum hari ini.',
            'requested_date.before_or_equal' =>
                'Pengajuan jadwal hanya dapat dilakukan maksimal satu bulan ke depan.',
        ]);

        $schedule = null;
        $target = null;

        if (in_array($type, ['ubah', 'tukar', 'batal'])) {
            if (!$own($d['schedule_id'])) {
                return back()->withInput()->withErrors([
                    'schedule_id' =>
                        'Jadwal tidak valid atau bukan milik Anda.',
                ]);
            }

            $schedule = EmployeeSchedule::find($d['schedule_id']);

            if (
                ScheduleRequest::where('schedule_id', $schedule->id)
                    ->where('status', 'menunggu')
                    ->exists()
            ) {
                return back()->withInput()->with(
                    'error',
                    'Sudah ada pengajuan yang menunggu untuk jadwal ini.'
                );
            }
        }

        if ($type === 'tukar') {
            $target = EmployeeSchedule::with('employee')
                ->where('id', $d['target_schedule_id'])
                ->where('status', 'aktif')
                ->whereDate('work_date', '>=', today())
                ->whereDate('work_date', '<=', $maxDate)
                ->first();

            if (
                !$target
                || $target->employee_id === $me->id
                || !$target->employee?->is_active
            ) {
                return back()->withInput()->withErrors([
                    'target_schedule_id' =>
                        'Jadwal tujuan tidak valid.',
                ]);
            }
        }

        $path = $request->hasFile('attachment')
            ? $request->file('attachment')->store(
                'attachments',
                'local'
            )
            : null;

        $r = ScheduleRequest::create([
            'employee_id' => $me->id,
            'type' => $type,
            'schedule_id' => $schedule?->id,
            'target_schedule_id' => $target?->id,
            'target_employee_id' => $target?->employee_id,
            'requested_date' => $d['requested_date'] ?? null,
            'requested_start' => $d['requested_start'] ?? null,
            'requested_end' => $d['requested_end'] ?? null,
            'requested_shift_id' => $d['requested_shift_id'] ?? null,
            'reason' => $d['reason'],
            'attachment' => $path,
            'status' => 'menunggu',
            'before_snapshot' => $schedule
                ? ScheduleService::snapshot($schedule)
                : null,
        ]);

        $typeLabels = [
            'ubah' => 'ubah jadwal',
            'minta' => 'pengajuan jadwal',
            'tukar' => 'tukar jadwal',
            'batal' => 'pembatalan jadwal',
        ];

        $label = $typeLabels[$type] ?? 'pengajuan jadwal';

        Notifier::toEmployee(
            $me,
            'Pengajuan diterima',
            'Pengajuan '.$label
                .' Anda telah diterima dan menunggu persetujuan.',
            route('pegawai.schedule-requests.index')
        );

        Notifier::toAdmins(
            'Pengajuan jadwal baru',
            "{$me->full_name} mengajukan {$label}.",
            route('admin.schedule-requests.show', $r)
        );

        ActivityLogger::log(
            'schedule_request.created',
            "Pegawai mengajukan {$label} #{$r->id}",
            $r
        );

        return redirect()
            ->route('pegawai.schedule-requests.index')
            ->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function cancel(ScheduleRequest $scheduleRequest)
    {
        abort_unless(
            $scheduleRequest->employee_id === $this->me()->id,
            403
        );

        if ($scheduleRequest->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pengajuan yang sudah diproses tidak dapat dibatalkan.'
            );
        }

        $scheduleRequest->update([
            'status' => 'dibatalkan',
        ]);

        ActivityLogger::log(
            'schedule_request.cancelled',
            "Pegawai membatalkan pengajuan jadwal #{$scheduleRequest->id}",
            $scheduleRequest
        );

        return back()->with(
            'success',
            'Pengajuan dibatalkan.'
        );
    }
}
