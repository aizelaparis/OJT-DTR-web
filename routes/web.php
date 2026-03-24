<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DtrController;

// ── Auth Routes ────────────────────────────────────────────────────────────
Route::get('/',        [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Protected Routes ───────────────────────────────────────────────────────
Route::get('/dashboard',   [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dtr',         [DtrController::class, 'index'])->name('dtr');
Route::post('/dtr/store',  [DtrController::class, 'store'])->name('dtr.store');
Route::post('/dtr/update', [DtrController::class, 'update'])->name('dtr.update');
Route::post('/dtr/delete', [DtrController::class, 'destroy'])->name('dtr.destroy');
Route::post('/dtr/select', [DtrController::class, 'select'])->name('dtr.select');