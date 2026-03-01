<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\user\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // halaman Landing Page
});


// ==========================================
// ROUTE MASYARAKAT (USER)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Route Laporan User
    Route::resource('reports', \App\Http\Controllers\User\ReportController::class)->names([
        'index' => 'user.reports.index',
        'create' => 'user.reports.create',
        'store' => 'user.reports.store',
        'show' => 'user.reports.show',
        'edit' => 'user.reports.edit',
        'update' => 'user.reports.update',
        'destroy' => 'user.reports.destroy',
    ]);
});


// ==========================================
// ROUTE ADMINISTRATOR (ADMIN)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

// ==========================================
// ROUTE PROFILE (BAWAAN BREEZE)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
