<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; // Kiểm tra dòng này
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\OrderController;

// Mặc định vào trang danh sách sinh viên
Route::get('/', function () {
    return redirect()->route('students.index');
});

// ==========================================
// BÀI 1: QUẢN LÝ SINH VIÊN
// ==========================================
Route::resource('students', StudentController::class);

// ==========================================
// BÀI 2: QUẢN LÝ KHO HÀNG (SẢN PHẨM)
// ==========================================
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::post('/', [ProductController::class, 'store'])->name('products.store');
    Route::patch('/{product}/stock', [ProductController::class, 'updateStock'])->name('products.updateStock');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// ==========================================
// BÀI 3: ĐĂNG KÝ MÔN HỌC
// ==========================================
Route::prefix('enrollments')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/courses', [EnrollmentController::class, 'storeCourse'])->name('courses.store');
    Route::post('/register', [EnrollmentController::class, 'storeEnroll'])->name('enrollments.store');
    Route::delete('/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
});

// ==========================================
// BÀI 4: HỆ THỐNG ĐƠN HÀNG (ORDER SYSTEM)
// ==========================================
Route::prefix('orders')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
});