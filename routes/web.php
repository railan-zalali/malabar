<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\StrategicController;
use App\Http\Controllers\JuklakController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\DashboardController;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

// Strategic Action Routes
Route::prefix('strategic')->name('strategic.')->group(function () {
    Route::get('/malabar', [StrategicController::class, 'malabar'])->name('malabar');
    Route::get('/kaligua', [StrategicController::class, 'kaligua'])->name('kaligua');
    Route::get('/pagaralam', [StrategicController::class, 'pagaralam'])->name('pagaralam');
    Route::get('/sedep', [StrategicController::class, 'sedep'])->name('sedep');
    Route::get('/rancabali', [StrategicController::class, 'rancabali'])->name('rancabali');
});

Route::get('/juklak', [JuklakController::class, 'index'])->name('juklak');
Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan');

// Dashboard Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/dashboard/onfarm', [DashboardController::class, 'onfarm'])->name('dashboard.onfarm');
    Route::get('/dashboard/offfarm', [DashboardController::class, 'offfarm'])->name('dashboard.offfarm');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
