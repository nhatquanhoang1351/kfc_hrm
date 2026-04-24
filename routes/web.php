<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\EmployeeShiftController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\LocationController;

Route::resource('locations', LocationController::class);

Route::get('/', [HomeController::class, 'index'])->name('home');

// 🔹 Trang tuyển dụng công khai
Route::get('/recruitments', [RecruitmentController::class, 'index'])->name('recruitments.index');
Route::get('/recruitments/manager', [RecruitmentController::class, 'manager'])->name('recruitments.manager');
Route::post('/recruitments/{id}/approve', [RecruitmentController::class, 'approve'])->name('recruitments.approve');
Route::post('/recruitments/{id}/reject', [RecruitmentController::class, 'reject'])->name('recruitments.reject');
Route::get('/tuyen-dung', [RecruitmentController::class, 'create'])->name('recruitments.create');
Route::post('/tuyen-dung', [RecruitmentController::class, 'store'])->name('recruitments.store');

// 🔹 Quản lý About
Route::prefix('about')->name('about.')->group(function () {
    Route::get('/', [AboutController::class, 'index'])->name('index');
    Route::get('/create', [AboutController::class, 'create'])->name('create');
    Route::post('/', [AboutController::class, 'store'])->name('store');
    Route::get('/manager', [AboutController::class, 'manager'])->name('manager');   // ← ĐÃ SỬA VỀ TÊN CHUẨN
    Route::get('/{id}', [AboutController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AboutController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AboutController::class, 'update'])->name('update');
    Route::delete('/{id}', [AboutController::class, 'destroy'])->name('destroy');
});

// 🔹 Admin Posts
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('posts', PostController::class)->names('admin.posts');
});

// 🔹 Tin tức
Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('news.index');
    Route::get('/{id}', [NewsController::class, 'show'])->name('news.show');
});

// 🔹 Quản lý nhân viên
Route::middleware(['auth'])->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::middleware(['admin_or_manager'])->group(function () {
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    });
});

// 🔹 Quản lý users (Admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// 🔹 Resource
Route::resource('positions', PositionController::class);
Route::resource('salaries', SalaryController::class);
Route::resource('shifts', ShiftController::class);
Route::resource('employee_shift', EmployeeShiftController::class);

// 🔹 Chấm công
Route::resource('attendance', AttendanceController::class);
Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.checkin');
Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.checkout');

// 🔹 Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// 🔹 Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔹 Trang tĩnh
Route::view('/careers', 'careers')->name('careers');