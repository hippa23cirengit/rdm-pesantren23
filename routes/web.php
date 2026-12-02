<?php

use App\Modules\AccessControl\Http\Controllers\LoginController;
use App\Modules\AccessControl\Http\Controllers\LogoutController;
use App\Modules\AccessControl\Http\Controllers\ResetPasswordController;
use App\Modules\AccessControl\Http\Controllers\SendPasswordResetLinkController;
use App\Modules\AccessControl\Http\Controllers\ShowDashboardController;
use App\Modules\AccessControl\Http\Controllers\ShowForgotPasswordController;
use App\Modules\AccessControl\Http\Controllers\ShowLoginController;
use App\Modules\AccessControl\Http\Controllers\ShowResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', ShowLoginController::class)->name('login');
    Route::post('/masuk', LoginController::class)->name('login.store');

    Route::get('/lupa-password', ShowForgotPasswordController::class)->name('password.request');
    Route::post('/lupa-password', SendPasswordResetLinkController::class)->name('password.email');

    Route::get('/reset-password/{token}', ShowResetPasswordController::class)->name('password.reset');
    Route::post('/reset-password', ResetPasswordController::class)->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', static fn () => redirect()->route('dashboard'));
    Route::get('/beranda', ShowDashboardController::class)->name('dashboard');
    Route::post('/keluar', LogoutController::class)->name('logout');
});
