<?php

use App\Modules\Auth\Controllers\ForgotPasswordController;
use App\Modules\Auth\Controllers\LoginController;
use App\Modules\Auth\Controllers\RegisterController;
use App\Modules\Auth\Controllers\ResetPasswordController;
use App\Modules\Billing\Controllers\PlanController;
use App\Modules\Billing\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Invitados ───
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:6,1');

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])
        ->name('password.email')->middleware('throttle:6,1');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ─── Público ───
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

// ─── Autenticados ───
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
    Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::get('/subscription', [SubscriptionController::class, 'current'])->name('subscription.current');
});

// ─── Admin ───
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/plans', [PlanController::class, 'adminIndex'])->name('admin.plans.index');
    Route::post('/plans', [PlanController::class, 'store'])->name('admin.plans.store');
    Route::put('/plans/{id}', [PlanController::class, 'update'])->name('admin.plans.update');
    Route::delete('/plans/{id}', [PlanController::class, 'destroy'])->name('admin.plans.destroy');
});