<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/users', [AdminUserController::class, 'index'])
        ->name('admin.users');
    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/admin/ojt-management', function () {
        return view('admin.ojtmanagement');
    })->name('admin.ojt-management');

    Route::get('/admin/staff-management', function () {
        return view('admin.staffmanagement');
    })->name('admin.staff-management');

    Route::get('/admin/attendances', function () {
        return view('admin.attendances');
    })->name('admin.attendances');

    Route::get('/admin/dtr-management', function () {
        return view('admin.dtrmanagement');
    })->name('admin.dtr-management');

    Route::get('/admin/biometrics', function () {
        return view('admin.biometrics');
    })->name('admin.biometrics');

    Route::get('/admin/reports', function () {
        return view('admin.reports');
    })->name('admin.reports');

    Route::get('/admin/audit-logs', function () {
        return view('admin.auditlogs');
    })->name('admin.audit-logs');

    Route::get('/admin/system-settings', function () {
        return view('admin.systemsettings');
    })->name('admin.system-settings');

    Route::get('/admin/profile', function () {
        return view('admin.profile', ['user' => request()->user()]);
    })->name('admin.profile');

    Route::get('/staff/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');

    Route::get('/staff/attendance', function () {
        return view('staff.attendance');
    })->name('staff.attendance');

    Route::get('/staff/my-dtr', function () {
        return view('staff.mydtr');
    })->name('staff.mydtr');

    Route::get('/staff/reports', function () {
        return view('staff.reports');
    })->name('staff.reports');

    Route::get('/staff/profile', function () {
        return view('staff.profile', ['user' => request()->user()]);
    })->name('staff.profile');

    Route::get('/ojt/dashboard', function () {
        return view('ojt.dashboard');
    })->name('ojt.dashboard');

    Route::get('/ojt/attendance', function () {
        return view('ojt.attendace');
    })->name('ojt.attendance');

    Route::get('/ojt/my-dtr', function () {
        return view('ojt.mydtr');
    })->name('ojt.mydtr');

    Route::get('/ojt/progress', function () {
        return view('ojt.ojtprogress');
    })->name('ojt.progress');

    Route::get('/ojt/schedule', function () {
        return view('ojt.ojtschedule');
    })->name('ojt.schedule');

    Route::get('/ojt/reports', function () {
        return view('ojt.reports');
    })->name('ojt.reports');

    Route::get('/ojt/profile', function () {
        return view('ojt.profile', ['user' => request()->user()]);
    })->name('ojt.profile');
});

require __DIR__.'/auth.php';
