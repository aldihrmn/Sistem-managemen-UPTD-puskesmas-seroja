<?php

namespace App\Services;

use App\Exceptions\ScheduleConflictException;
use App\Models\EmployeeSchedule;
use App\Models\ScheduleRequest;
use Illuminate\Support\Facades\DB;

class ScheduleRequestService
{
    /**
     * Menampilkan daftar tanggal pengajuan bulanan.
     */
    public function preview(ScheduleRequest $r): array
    {
        if ($r->type === 'minta' && $r->items()->exists()) {
            return $r->items()
                ->with('department')
                ->orderBy('requested_date')
                ->get()
                ->map(function ($item) {
                    return [
                        'tanggal' => $item->requested_date
                            ? $item->requested_date->format('Y-m-d')
                            : '-',
                        'unit_pelayanan' => $item->department?->name ?? '-',
                        'catatan' => $item->notes ?? '-',
                    ];
                })
                ->values()
                ->all();
        }

        return [];
    }

    /**
     * Menyetujui pengajuan.
     *
     * Untuk pengajuan bulanan, admin harus mengisi jam
     * mulai dan selesai pada setiap tanggal.
     */
    public function approve(
        ScheduleRequest $r,
        $admin = null,
        ?string $decisionNote = null,
        array $times = []
    ): ScheduleRequest {
        $result = DB::transaction(function () use (
            $r,
            $admin,
            $decisionNote,
            $times
        ) {
            $r = ScheduleRequest::with([
                'employee',
                'items.department',
            ])
                ->lockForUpdate()
                ->findOrFail($r->id);

            if ($r->status !== 'menunggu') {
                throw new ScheduleConflictException(
                    'Pengajuan sudah diproses sebelumnya.'
                );
            }

            $before = $r->before_snapshot ?? [];
            $after = [];

            // Proses khusus pengajuan jadwal bulanan.
            if ($r->type === 'minta' && $r->items->isNotEmpty()) {
                if (! $r->employee) {
                    throw new ScheduleConflictException(
                        'Data pegawai tidak ditemukan.'
                    );
                }

                foreach ($r->items->sortBy('requested_date') as $item) {
                    $input = $times[$item->id] ?? null;

                    if (! is_array($input)) {
                        throw new ScheduleConflictException(
                            'Jam kerja untuk tanggal '
                            .$item->requested_date->format('d/m/Y')
                            .' belum diisi.'
                        );
                    }

                    $start = $input['requested_start'] ?? '';
                    $end = $input['requested_end'] ?? '';

                    if (
                        ! preg_match('/^\d{2}:\d{2}$/', $start) ||
                        ! preg_match('/^\d{2}:\d{2}$/', $end)
                    ) {
                        throw new ScheduleConflictException(
                            'Format jam kerja tidak valid.'
                        );
                    }

                    if ($start === $end) {
                        throw new ScheduleConflictException(
                            'Jam mulai dan jam selesai tidak boleh sama pada '
                            .$item->requested_date->format('d/m/Y')
                            .'.'
                        );
                    }

                    // Jika jam selesai lebih kecil daripada jam mulai,
                    // jadwal dianggap melewati tengah malam.
                    $crossesMidnight = $end < $start;

                    $date = $item->requested_date->format('Y-m-d');

                    // Periksa benturan jadwal dan izin/cuti yang disetujui.
                    $problems = ScheduleService::problems(
                        (int) $r->employee_id,
                        $date,
                        $start,
                        $end,
                        $crossesMidnight
                    );

                    if (! empty($problems)) {
                        throw new ScheduleConflictException(
                            implode(' ', $problems)
                        );
                    }

                    // Buat jadwal pegawai.
                    $schedule = EmployeeSchedule::create([
                        'employee_id' => $r->employee_id,
                        'shift_id' => null,
                        'work_date' => $date,
                        'start_time' => $start,
                        'end_time' => $end,
                        'crosses_midnight' => $crossesMidnight,
                        'location' => $item->department?->name,
                        'notes' => $item->notes,
                        'status' => 'aktif',
                        'created_by' => $admin?->id,
                    ]);

                    // Simpan jam keputusan admin pada detail pengajuan.
                    $item->update([
                        'shift_id' => null,
                        'requested_start' => $start,
                        'requested_end' => $end,
                        'crosses_midnight' => $crossesMidnight,
                    ]);

                    $after[] = [
                        'schedule_id' => $schedule->id,
                        'tanggal' => $date,
                        'unit_pelayanan' => $item->department?->name,
                        'jam_mulai' => $start,
                        'jam_selesai' => $end,
                        'crosses_midnight' => $crossesMidnight,
                    ];
                }
            }

            $r->status = 'disetujui';
            $r->processed_at = now();
            $r->processed_by = $admin?->id;
            $r->decision_note = $decisionNote;
            $r->before_snapshot = $before;
            $r->after_snapshot = $after;

            $r->save();

            return $r;
        });

        // Kirim notifikasi setelah transaksi berhasil.
        $result->load('employee.user');

        Notifier::toEmployee(
            $result->employee,
            'Pengajuan jadwal disetujui',
            'Pengajuan jadwal Anda telah disetujui oleh admin. Silakan periksa jadwal kerja Anda.',
            route('pegawai.schedule-requests.index')
        );

        return $result;
    }

    /**
     * Menolak pengajuan.
     */
    public function reject(
        ScheduleRequest $r,
        $admin = null,
        ?string $reason = null
    ): ScheduleRequest {
        $result = DB::transaction(function () use (
            $r,
            $admin,
            $reason
        ) {
            $r = ScheduleRequest::lockForUpdate()
                ->findOrFail($r->id);

            if ($r->status !== 'menunggu') {
                throw new ScheduleConflictException(
                    'Pengajuan sudah diproses sebelumnya.'
                );
            }

            $r->status = 'ditolak';
            $r->processed_at = now();
            $r->processed_by = $admin?->id;
            $r->decision_note = $reason;
            $r->save();

            return $r;
        });

        $result->load('employee.user');

        Notifier::toEmployee(
            $result->employee,
            'Pengajuan jadwal ditolak',
            'Pengajuan jadwal Anda ditolak oleh admin. Catatan: '
                .($reason ?: 'Tidak ada catatan.'),
            route('pegawai.schedule-requests.index')
        );

        return $result;
    }
}
