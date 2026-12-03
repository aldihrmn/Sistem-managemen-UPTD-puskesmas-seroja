<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\ScheduleRequest;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = today();

        // Total seluruh pegawai
        $totalEmployees = Employee::count();

        // Total pegawai aktif
        $activeEmployees = Employee::where('is_active', true)->count();

        // Jumlah pegawai yang memiliki jadwal hari ini
        $scheduledToday = EmployeeSchedule::whereDate('work_date', $today)
            ->where('status', 'aktif')
            ->distinct()
            ->count('employee_id');

        // Jumlah pengajuan jadwal yang menunggu
        $pendingRequests = ScheduleRequest::where('status', 'menunggu')
            ->count();

        // Data unit kerja dan jumlah pegawai aktif
        $departments = Department::withCount([
            'employees' => function ($query) {
                $query->where('is_active', true);
            }
        ])
            ->orderBy('name')
            ->get();

        // Jadwal pegawai hari ini
        $todaySchedules = EmployeeSchedule::with([
            'employee.department',
            'shift'
        ])
            ->whereDate('work_date', $today)
            ->where('status', 'aktif')
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        // Pengajuan jadwal terbaru
        $latestRequests = ScheduleRequest::with('employee')
            ->latest()
            ->limit(5)
            ->get();

        // Pengumuman terbaru
        $announcements = Announcement::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Riwayat aktivitas terbaru
        $activities = ActivityLog::with('user')
            ->latest()
            ->limit(6)
            ->get();

        // Grafik jumlah jadwal dalam 6 bulan terakhir
        $chart = collect(range(5, 0))->map(function ($i) {

            $month = now()->startOfMonth()->subMonths($i);

            $count = EmployeeSchedule::whereBetween('work_date', [
                $month->toDateString(),
                $month->copy()->endOfMonth()->toDateString()
            ])
                ->where('status', 'aktif')
                ->count();

            return [
                'label' => $month->translatedFormat('M'),
                'count' => $count,
            ];
        });

        return view('admin.dashboard', [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'scheduledToday' => $scheduledToday,
            'pendingRequests' => $pendingRequests,
            'todaySchedules' => $todaySchedules,
            'chart' => $chart,
            'departments' => $departments,
            'latestRequests' => $latestRequests,
            'activities' => $activities,
            'announcements' => $announcements,
        ]);
    }
}
