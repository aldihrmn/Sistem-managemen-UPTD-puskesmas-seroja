<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncement;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\ReportController as AdminReport;
use App\Http\Controllers\Admin\ScheduleController as AdminSchedule;
use App\Http\Controllers\Admin\ScheduleRequestController as AdminScheduleRequest;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pegawai\AnnouncementController as PegawaiAnnouncement;
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboard;
use App\Http\Controllers\Pegawai\ProfileController;
use App\Http\Controllers\Pegawai\ReportController as PegawaiReport;
use App\Http\Controllers\Pegawai\RequestController;
use App\Http\Controllers\Pegawai\ScheduleController as PegawaiSchedule;
use App\Http\Controllers\Pegawai\ScheduleRequestController as PegawaiScheduleRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/* ===================== HALAMAN UTAMA ===================== */

Route::get('/', fn () => Auth::check()
    ? redirect()->route(Auth::user()->dashboardRoute())
    : redirect()->route('login'));

/* ===================== AUTH ===================== */

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');

    // Registrasi satu halaman (Admin / Pegawai)
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

/* ===================== AUTHENTICATED ===================== */

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Lampiran
    Route::get('/attachments/{type}/{id}', AttachmentController::class)
        ->where([
            'type' => 'schedule|leave',
            'id' => '[0-9]+',
        ])
        ->name('attachments.show');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
});

/* ===================== ADMIN ===================== */

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', AdminDashboard::class)
            ->name('dashboard');

        // Data Pegawai
        Route::resource('employees', EmployeeController::class)
            ->except('destroy');

        Route::patch('employees/{employee}/toggle', [EmployeeController::class, 'toggle'])
            ->name('employees.toggle');

        Route::post('employees/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])
            ->name('employees.reset-password');

        // Master Unit Kerja dan Jabatan
        Route::prefix('master/{type}')
            ->where(['type' => 'department|position'])
            ->name('master.')
            ->controller(MasterDataController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{id}', 'update')->name('update');
                Route::patch('/{id}/toggle', 'toggle')->name('toggle');
            });

        // Jadwal
        Route::resource('schedules', AdminSchedule::class)
            ->except('destroy');

        Route::patch('schedules/{schedule}/cancel', [AdminSchedule::class, 'cancel'])
            ->name('schedules.cancel');

        // Jenis Jadwal
        Route::controller(ShiftController::class)
            ->prefix('shifts')
            ->name('shifts.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{shift}', 'update')->name('update');
                Route::patch('/{shift}/toggle', 'toggle')->name('toggle');
            });

        // Pengajuan Jadwal
        Route::controller(AdminScheduleRequest::class)
            ->prefix('schedule-requests')
            ->name('schedule-requests.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/{scheduleRequest}', 'show')->name('show');
                Route::patch('/{scheduleRequest}/approve', 'approve')->name('approve');
                Route::patch('/{scheduleRequest}/reject', 'reject')->name('reject');
            });

        // Cuti / Izin / Sakit
        Route::prefix('approvals/{type}')
            ->where(['type' => 'leave'])
            ->name('approvals.')
            ->controller(ApprovalController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::patch('/{id}/approve', 'approve')->name('approve');
                Route::patch('/{id}/reject', 'reject')->name('reject');
            });

        // Pengumuman
        Route::resource('announcements', AdminAnnouncement::class)
            ->except('show');

        // Riwayat Aktivitas
        Route::get('activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // Pengaturan
        Route::controller(SettingController::class)
            ->prefix('settings')
            ->name('settings.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::put('/', 'update')->name('update');
                Route::post('/holidays', 'storeHoliday')->name('holidays.store');
                Route::delete('/holidays/{holiday}', 'destroyHoliday')
                    ->name('holidays.destroy');
            });

        // Laporan Admin
        Route::controller(AdminReport::class)
            ->prefix('reports')
            ->name('reports.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/print', 'print')->name('print');
                Route::get('/pdf', 'pdf')->name('pdf');
                Route::get('/excel', 'excel')->name('excel');
            });
});

/* ===================== PEGAWAI ===================== */

Route::middleware(['auth', 'role:pegawai'])
    ->prefix('pegawai')
    ->name('pegawai.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', PegawaiDashboard::class)
            ->name('dashboard');

        // Jadwal Pegawai
        Route::get('/schedules', [PegawaiSchedule::class, 'index'])
            ->name('schedules.index');

        // Pengajuan Jadwal
        Route::controller(PegawaiScheduleRequest::class)
            ->prefix('schedule-requests')
            ->name('schedule-requests.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::patch('/{scheduleRequest}/cancel', 'cancel')
                    ->name('cancel');
            });

        // Pengajuan Cuti / Izin / Sakit
        Route::prefix('requests/{type}')
            ->where(['type' => 'leave'])
            ->name('requests.')
            ->controller(RequestController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::patch('/{id}/cancel', 'cancel')->name('cancel');
            });

        // Pengumuman Pegawai
        Route::get('/announcements', [PegawaiAnnouncement::class, 'index'])
            ->name('announcements.index');

        // Laporan Pegawai
        Route::controller(PegawaiReport::class)
            ->prefix('report')
            ->name('report.')
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/print', 'print')->name('print');
            });

        // Profil Pegawai
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
});
