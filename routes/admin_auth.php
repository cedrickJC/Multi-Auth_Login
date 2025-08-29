<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardOverviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;

// Admin Routes
Route::prefix('admin')->group(function () {
    // Public admin routes (login)
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('login', [LoginController::class, 'login'])->name('admin.login.submit');
    });

    // Protected admin routes (requires authentication)
    Route::middleware(['auth', 'admin'])->group(function () {
        // Dashboard routes
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('dashboard/overview', [DashboardOverviewController::class, 'index'])->name('admin.dashboard.overview');
        
        // Profile routes
        Route::get('profile', [ProfileController::class, 'index'])->name('admin.profile');
        Route::put('profile', [ProfileController::class, 'update'])->name('admin.profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
        Route::delete('profile', [ProfileController::class, 'destroy'])->name('admin.profile.delete');
        
        // Logout route
        Route::post('logout', [LoginController::class, 'logout'])->name('admin.logout');
    });
});
