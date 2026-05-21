<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Placeholder;
use App\Livewire\Admin\Employees\EmployeeIndex;
use App\Livewire\Admin\Divisions\DivisionIndex;
use App\Livewire\My\Leave\LeaveIndex;
use App\Livewire\Admin\Attendance\AttendanceIndex;
use App\Livewire\Admin\Payroll\PayrollIndex;
use App\Livewire\Admin\Payroll\ComponentIndex;
use App\Livewire\Admin\Shifts\ShiftIndex;
use App\Livewire\Admin\Shifts\ShiftMapping;
use App\Livewire\Admin\Kpi\KpiIndex;
use App\Livewire\My\PayslipIndex;
use App\Livewire\My\ProfileIndex;
use App\Livewire\Manager\TeamIndex;
use App\Livewire\Manager\LeaveApprovalIndex;
use App\Livewire\Manager\KpiInputIndex;
use App\Livewire\Admin\Positions\PositionIndex;
use App\Livewire\Admin\Attendance\AttendanceRecap;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
    // Stub for future
    Route::get('forgot-password', function () { return 'Forgot Password Page'; })->name('password.request');
});

// Auth Routes (All Roles)
Route::middleware(['auth'])->group(function () {
    
    // Auth mechanism logout
    Route::post('logout', function () {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profile', ProfileIndex::class)->name('profile');
    Route::get('/notifications', Placeholder::class)->defaults('pageName', 'Notifikasi')->name('notifications');
    
    // Employee Self-Service
    Route::prefix('my')->name('my.')->group(function () {
        Route::get('profile', ProfileIndex::class)->name('profile');
        Route::get('payslips', PayslipIndex::class)->name('payslips');
        Route::get('attendance', \App\Livewire\My\Attendance\AttendanceIndex::class)->name('attendance');
        Route::get('schedule', \App\Livewire\My\ScheduleIndex::class)->name('schedule');
        Route::get('leave', LeaveIndex::class)->name('leave.index');
        Route::get('overtime', \App\Livewire\My\OvertimeIndex::class)->name('overtime.index');
    });

    // Manager, HR, and Admin can view/add employees
    Route::middleware(['role:super_admin|hr_manager|manager'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('employees', EmployeeIndex::class)->name('employees.index');
    });

    // HR & Admin Only
    Route::middleware(['role:super_admin|hr_manager'])->prefix('admin')->name('admin.')->group(function () {
        // Keep the rest as stubs for now
        Route::get('divisions', DivisionIndex::class)->name('divisions.index');
        Route::get('positions', PositionIndex::class)->name('positions.index');
        
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', PayrollIndex::class)->name('index');
            Route::get('generate', Placeholder::class)->defaults('pageName', 'Generate Payroll')->name('generate');
            Route::get('components', ComponentIndex::class)->name('components.index');
            Route::get('salaries', \App\Livewire\Admin\Payroll\EmployeeSalaryIndex::class)->name('salaries.index');
        });

        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', AttendanceIndex::class)->name('index');
            Route::get('recap', AttendanceRecap::class)->name('recap');
        });

        Route::prefix('shifts')->name('shifts.')->group(function () {
            Route::get('/', ShiftIndex::class)->name('index');
            Route::get('/mapping', ShiftMapping::class)->name('mapping');
        });
        Route::get('kpi', KpiIndex::class)->name('kpi.index');
        Route::get('reports', Placeholder::class)->defaults('pageName', 'Laporan')->name('reports');
    });

    // Manager & Admin
    Route::middleware(['role:manager|hr_manager|super_admin'])->prefix('manager')->name('manager.')->group(function () {
        Route::get('team', TeamIndex::class)->name('team');
        Route::get('shifts', \App\Livewire\Manager\ShiftIndex::class)->name('shifts');
        Route::get('attendance', \App\Livewire\Manager\AttendanceIndex::class)->name('attendance');
        Route::get('leave-approvals', LeaveApprovalIndex::class)->name('leave_approvals');
        Route::get('payroll', \App\Livewire\Manager\PayrollIndex::class)->name('payroll');
        Route::get('kpi-input', KpiInputIndex::class)->name('kpi_input');
    });
});
