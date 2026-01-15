<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Halaman Welcome
Route::get('/', [AuthController::class, 'welcome'])->name('welcome');

// Halaman Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Halaman Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Forgot Password (AJAX)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.post');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/update-password', [AuthController::class, 'updatePassword'])->name('update.password');

// Dashboard (setelah login berhasil)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/jurnal', [DashboardController::class, 'jurnal'])->name('dashboard.jurnal');
    Route::get('/dashboard/report', [DashboardController::class, 'report'])->name('dashboard.report');
    Route::get('/dashboard/database-user', [DashboardController::class, 'databaseUser'])->name('dashboard.database-user');
    
    // Database User Sub Menu
    Route::get('/dashboard/database-user/update-data', [DashboardController::class, 'updateData'])->name('dashboard.database-user.update-data');
    Route::get('/dashboard/database-user/reset-password', [DashboardController::class, 'resetPassword'])->name('dashboard.database-user.reset-password');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});