<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\DashboardKtuController;
use App\Http\Controllers\DashboardTuController;
use App\Http\Controllers\DashboardKepsekController;
use App\Http\Controllers\FormSuratController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::middleware('role:GURU')->group(function () {
        Route::get('/dashboard-guru', [DashboardGuruController::class, 'index'])->name('dashboard.guru');
        Route::post('/dashboard-guru', [DashboardGuruController::class, 'handleAction']);
        Route::get('/form-surat', [FormSuratController::class, 'index'])->name('form.surat');
        Route::post('/form-surat', [FormSuratController::class, 'store']);
    });
    Route::middleware('role:KTU')->group(function () {
        Route::get('/dashboard-ktu', [DashboardKtuController::class, 'index'])->name('dashboard.ktu');
        Route::post('/dashboard-ktu', [DashboardKtuController::class, 'handleAction']);
    });
    Route::middleware('role:TU')->group(function () {
        Route::get('/dashboard-tu', [DashboardTuController::class, 'index'])->name('dashboard.tu');
        Route::post('/dashboard-tu', [DashboardTuController::class, 'handleAction']);
    });
    Route::middleware('role:KEPSEK')->group(function () {
        Route::get('/dashboard-kepsek', [DashboardKepsekController::class, 'index'])->name('dashboard.kepsek');
        Route::post('/dashboard-kepsek', [DashboardKepsekController::class, 'handleAction']);
    });
});