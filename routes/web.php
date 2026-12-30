<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCafeController;
use App\Http\Controllers\OwnerAuthController;
use App\Http\Controllers\OwnerCafeController;

// ==========================================
// 1. واجهة الزبون والزوار (عامة)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cafes/{cafe}', [HomeController::class, 'show'])->name('cafes.show');

// ==========================================
// 2. بوابة صاحب الكافيه (Owner)
// ==========================================
Route::get('/owner/login', [OwnerAuthController::class, 'showLogin'])->name('owner.login');
Route::post('/owner/login', [OwnerAuthController::class, 'login'])->name('owner.login.submit');
Route::post('/owner/register-cafe', [OwnerAuthController::class, 'registerCafe'])->name('owner.register');

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerCafeController::class, 'index'])->name('dashboard');
    Route::put('/cafes/{cafe}', [OwnerCafeController::class, 'update'])->name('cafes.update');
    Route::post('/logout', [OwnerAuthController::class, 'logout'])->name('logout');
});

// ==========================================
// 3. لوحة مدير النظام (Admin)
// ==========================================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // إدارة المناطق الجغرافية
    Route::post('/locations', [AdminController::class, 'storeLocation'])->name('locations.store');
    Route::delete('/locations/{location}', [AdminController::class, 'destroyLocation'])->name('locations.destroy');

    // إدارة الكافيهات (إضافة مباشر / قبول / رفض / إخفاء-إظهار / حذف)
    Route::post('/cafes', [AdminController::class, 'storeCafe'])->name('cafes.store');
    Route::patch('/cafes/{cafe}/approve', [AdminController::class, 'approve'])->name('cafes.approve');
    Route::patch('/cafes/{cafe}/reject', [AdminController::class, 'reject'])->name('cafes.reject');
    Route::patch('/cafes/{cafe}/toggle', [AdminController::class, 'toggleVisibility'])->name('cafes.toggle');
    Route::delete('/cafes/{cafe}', [AdminController::class, 'destroyCafe'])->name('cafes.destroy');
});
Route::get('/admin/cafes/{cafe}/edit', [AdminCafeController::class, 'edit'])->name('admin.cafes.edit');
Route::put('/admin/cafes/{cafe}', [AdminCafeController::class, 'update'])->name('admin.cafes.update');
