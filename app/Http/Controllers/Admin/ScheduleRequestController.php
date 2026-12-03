<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ScheduleConflictException;
use App\Http\Controllers\Controller;
use App\Models\ScheduleRequest;
use App\Services\ScheduleRequestService;
use Illuminate\Http\Request;

class ScheduleRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('admin.schedule-requests.index', [
            'requests' => ScheduleRequest::with(['employee'])
                ->when(
                    in_array($status, [
                        'menunggu',
                        'disetujui',
                        'ditolak',
                        'dibatalkan',
                    ]),
                    fn ($q) => $q->where('status', $status)
                )
                ->latest()
                ->paginate(15)
                ->withQueryString(),

            'status' => $status,
        ]);
    }

    public function show(
        ScheduleRequest $scheduleRequest,
        ScheduleRequestService $svc
    ) {
        $scheduleRequest->load([
            'employee.department',
            'schedule.shift',
            'targetEmployee',
            'targetSchedule',
            'processor',
            'items.department',
        ]);

        $isMonthly = $scheduleRequest->type === 'minta'
            && $scheduleRequest->items->isNotEmpty();

        return view('admin.schedule-requests.show', [
            'r' => $scheduleRequest,

            // Daftar tanggal bulanan bukan daftar benturan jadwal.
            'problems' => $isMonthly
                ? []
                : (
                    $scheduleRequest->status === 'menunggu'
                        ? $svc->preview($scheduleRequest)
                        : []
                ),
        ]);
    }

    public function approve(
        Request $request,
        ScheduleRequest $scheduleRequest,
        ScheduleRequestService $svc
    ) {
        $data = $request->validate([
            'decision_note' => [
                'nullable',
                'string',
                'max:500',
            ],

            'items' => [
                'sometimes',
                'array',
            ],

            'items.*.requested_start' => [
                'required_with:items',
                'date_format:H:i',
            ],

            'items.*.requested_end' => [
                'required_with:items',
                'date_format:H:i',
            ],
        ]);

        try {
            $svc->approve(
                $scheduleRequest,
                $request->user(),
                $data['decision_note'] ?? null,
                $data['items'] ?? []
            );
        } catch (ScheduleConflictException $e) {
            return back()
                ->withInput()
                ->with('error', 'Tidak dapat disetujui: '.$e->getMessage());
        }

        return redirect()
            ->route('admin.schedule-requests.show', $scheduleRequest)
            ->with('success', 'Pengajuan disetujui dan jadwal berhasil dibuat.');
    }

    public function reject(
        Request $request,
        ScheduleRequest $scheduleRequest,
        ScheduleRequestService $svc
    ) {
        $data = $request->validate(
            [
                'decision_note' => [
                    'required',
                    'string',
                    'max:500',
                ],
            ],
            [
                'decision_note.required' => 'Alasan penolakan wajib diisi.',
            ]
        );

        try {
            $svc->reject(
                $scheduleRequest,
                $request->user(),
                $data['decision_note']
            );
        } catch (ScheduleConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.schedule-requests.show', $scheduleRequest)
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}
