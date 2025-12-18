<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeController;
use App\Models\Employee; // Pastikan Employee Model di-import

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Employees (CRUD)
    Route::resource('employees', EmployeeController::class);

    // =========================================================================
    // RUTE KEHADIRAN (ATTENDANCE)
    // =========================================================================
    
    // [1] Rute Tampil Form (GET) - Menggunakan Route Model Binding {employee}
    Route::get('/attendances/create/{employee}', [AttendanceController::class, 'create'])
        ->name('attendance.create'); 
        
    // [2] Rute Simpan Data (POST) - Dipanggil oleh Form
    Route::post('/attendances', [AttendanceController::class, 'store'])
        ->name('attendance.store');
    
    // Rute Menampilkan Detail Kehadiran Karyawan
    Route::get('/employees/{employee}/attendances', [AttendanceController::class, 'show'])
        ->name('employee.attendance');

    // Rute Menampilkan Detail Item Attendance (Jika ada)
    Route::get('/attendances/{attendance}', [AttendanceController::class, 'showItem'])
        ->name('attendance.show');
        
    // =========================================================================
    // RUTE BARU UNTUK EXPORT PDF (Memperbaiki RouteNotFoundException)
    // =========================================================================
    Route::post('/employees/{employee}/attendances/export', [AttendanceController::class, 'exportPdf'])
         ->name('attendance.export.pdf');
    // =========================================================================
});
