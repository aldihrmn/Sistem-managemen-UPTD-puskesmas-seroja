<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use App\Models\ScheduleRequest;
use App\Models\Setting;
use Carbon\Carbon;

class ReportService
{
    /**
     * Kolom laporan utama.
     * Tidak menggunakan data absensi dan lembur.
     */
    public static function columns(): array
    {
        return [
            'Nama Pegawai' => 'name',
            'NIP' => 'nip',
            'Unit Kerja' => 'department',
            'Jabatan' => 'position',
            'Profesi' => 'profession',
            'Status Pegawai' => 'employment_status',
            'Jadwal Aktif' => 'scheduled',
            'Jadwal Dibatalkan' => 'cancelled',
            'Pengajuan Jadwal' => 'req_total',
            'Disetujui' => 'req_approved',
            'Ditolak' => 'req_rejected',
            'Menunggu' => 'req_pending',
            'Total Cuti' => 'cuti',
            'Total Izin' => 'izin',
            'Total Sakit' => 'sakit',
        ];
    }

    private const SUM_KEYS = [
        'scheduled',
        'cancelled',
        'req_total',
        'req_approved',
        'req_rejected',
        'req_pending',
        'cuti',
        'izin',
        'sakit',
    ];

    /**
     * Membuat laporan bulanan pegawai.
     */
    public static function monthly(
        int $month,
        int $year,
        array $f = [],
        ?int $onlyEmployee = null
    ): array {
        $from = Carbon::create($year, $month, 1)->startOfDay();
        $to = $from->copy()->endOfMonth();

        $fromS = $from->toDateString();
        $toS = $to->toDateString();

        // Mengambil data pegawai.
        $employees = Employee::with(['department', 'position'])
            ->when($onlyEmployee, fn ($q) =>
                $q->where('id', $onlyEmployee)
            )
            ->when(! empty($f['q']), fn ($q) =>
                $q->where(function ($w) use ($f) {
                    $w->where('full_name', 'like', "%{$f['q']}%")
                        ->orWhere('nip', 'like', "%{$f['q']}%");
                })
            )
            ->when(! empty($f['department_id']), fn ($q) =>
                $q->where('department_id', $f['department_id'])
            )
            ->when(! empty($f['position_id']), fn ($q) =>
                $q->where('position_id', $f['position_id'])
            )
            ->when(! empty($f['profession']), fn ($q) =>
                $q->where('profession', $f['profession'])
            )
            ->when(! empty($f['employment_status']), fn ($q) =>
                $q->where('employment_status', $f['employment_status'])
            )
            ->orderBy('full_name')
            ->get();

        $ids = $employees->pluck('id');

        // Jadwal kerja dalam periode laporan.
        $schedules = EmployeeSchedule::whereIn('employee_id', $ids)
            ->whereBetween('work_date', [$fromS, $toS])
            ->get()
            ->groupBy('employee_id');

        // Pengajuan perubahan jadwal berdasarkan tanggal pengajuan.
        $scheduleRequests = ScheduleRequest::whereIn('employee_id', $ids)
            ->whereBetween('created_at', [
                $from,
                $to->copy()->endOfDay()
            ])
            ->get()
            ->groupBy('employee_id');

        // Cuti, izin, dan sakit berdasarkan tanggal yang diajukan.
        // Pengajuan dihitung jika rentang tanggalnya beririsan
        // dengan periode laporan.
        $leaveRequests = LeaveRequest::whereIn('employee_id', $ids)
            ->whereDate('start_date', '<=', $toS)
            ->whereDate('end_date', '>=', $fromS)
            ->get()
            ->groupBy('employee_id');

        $rows = collect();

        foreach ($employees as $employee) {
            $employeeSchedules = $schedules->get(
                $employee->id,
                collect()
            );

            $employeeRequests = $scheduleRequests->get(
                $employee->id,
                collect()
            );

            $employeeLeaves = $leaveRequests->get(
                $employee->id,
                collect()
            );

            $activeSchedules = $employeeSchedules->where(
                'status',
                'aktif'
            );

            $cancelledSchedules = $employeeSchedules->where(
                'status',
                'dibatalkan'
            );

            $approvedRequests = $employeeRequests->where(
                'status',
                'disetujui'
            );

            $rejectedRequests = $employeeRequests->where(
                'status',
                'ditolak'
            );

            $pendingRequests = $employeeRequests->where(
                'status',
                'menunggu'
            );

            $row = [
                'id' => $employee->id,

                'name' => $employee->full_name,

                'nip' => $employee->nip ?: '-',

                'department' => $employee->department?->name ?? '-',

                'position' => $employee->position?->name ?? '-',

                'profession' => $employee->profession ?? '-',

                'employment_status' => $employee->employment_status ?? '-',

                'active' => (bool) $employee->is_active,

                // Jadwal kerja.
                'scheduled' => $activeSchedules->count(),

                'cancelled' => $cancelledSchedules->count(),

                // Pengajuan perubahan jadwal.
                'req_total' => $employeeRequests->count(),

                'req_approved' => $approvedRequests->count(),

                'req_rejected' => $rejectedRequests->count(),

                'req_pending' => $pendingRequests->count(),

                // Pengajuan cuti.
                'cuti' => $employeeLeaves
                    ->where('type', 'cuti')
                    ->count(),

                // Pengajuan izin.
                'izin' => $employeeLeaves
                    ->where('type', 'izin')
                    ->count(),

                // Pengajuan sakit.
                'sakit' => $employeeLeaves
                    ->where('type', 'sakit')
                    ->count(),
            ];

            $hasData =
                $row['scheduled'] +
                $row['cancelled'] +
                $row['req_total'] +
                $row['cuti'] +
                $row['izin'] +
                $row['sakit'] > 0;

            if ($onlyEmployee || $row['active'] || $hasData) {
                $rows->push($row);
            }
        }

        // Total keseluruhan.
        $totals = [];

        foreach (self::SUM_KEYS as $key) {
            $totals[$key] = $rows->sum($key);
        }

        // Rekap berdasarkan unit kerja.
        $byDept = $rows->groupBy('department')
            ->map(function ($group, $department) {
                $result = [
                    'department' => $department,
                    'employees' => $group->count(),
                ];

                foreach (self::SUM_KEYS as $key) {
                    $result[$key] = $group->sum($key);
                }

                return $result;
            })
            ->values();

        return [
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'byDept' => $byDept,
            'totals' => $totals,
            'activeCount' => $rows->where('active', true)->count(),
        ];
    }

    /**
     * Informasi identitas laporan.
     */
    public static function meta(array $report, $user): array
    {
        return [
            'report' => $report,
            'institution' => Setting::get(
                'institution_name',
                'Puskesmas Seroja'
            ),
            'creator' => $user->name,
            'generatedAt' => now(),
            'periodLabel' => $report['from']->translatedFormat('F Y'),
        ];
    }
}
