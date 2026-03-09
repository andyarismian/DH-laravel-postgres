<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('yayasan')->group(function () {
        Route::get('/', [\App\Http\Controllers\YayasanController::class, 'index'])->name('yayasan.index');
        Route::post('/', [\App\Http\Controllers\YayasanController::class, 'store'])->name('yayasan.store');
        Route::put('/{id}', [\App\Http\Controllers\YayasanController::class, 'update'])->name('yayasan.update');
        Route::delete('/{id}', [\App\Http\Controllers\YayasanController::class, 'destroy'])->name('yayasan.destroy');
    });

    Route::prefix('sekolah')->group(function () {
        Route::get('/', [\App\Http\Controllers\SekolahController::class, 'index'])->name('sekolah.index');
        Route::post('/', [\App\Http\Controllers\SekolahController::class, 'store'])->name('sekolah.store');
        Route::put('/{id}', [\App\Http\Controllers\SekolahController::class, 'update'])->name('sekolah.update');
        Route::delete('/{id}', [\App\Http\Controllers\SekolahController::class, 'destroy'])->name('sekolah.destroy');
    });
});
