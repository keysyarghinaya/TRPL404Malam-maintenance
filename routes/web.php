<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DombaController;
use App\Http\Controllers\BreedingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScanController;

// Halaman utama redirect ke login
Route::get('/', fn() => redirect()->route('login'));

// Routes yang memerlukan login
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Data Domba
    Route::resource('domba', DombaController::class);

    // Rekomendasi & Riwayat Breeding
    Route::prefix('breeding')->name('breeding.')->group(function () {
        Route::get('/',             [BreedingController::class, 'index'])->name('index');
        Route::get('/rekomendasi',  [BreedingController::class, 'rekomendasi'])->name('rekomendasi');
        Route::post('/rekomendasi', [BreedingController::class, 'prosesRekomendasi'])->name('proses');
        Route::get('/{id}',         [BreedingController::class, 'show'])->name('show');
        Route::post('/{id}/setujui',[BreedingController::class, 'setujui'])->name('setujui');
        Route::post('/{id}/tolak',  [BreedingController::class, 'tolak'])->name('tolak');
    });

    // Scan Ear Tag via Raspberry Pi
    Route::prefix('scan')->name('scan.')->group(function () {
        Route::get('/',     [ScanController::class, 'index'])->name('index');
        Route::post('/',    [ScanController::class, 'prosesScan'])->name('proses');
        Route::get('/log',  [ScanController::class, 'log'])->name('log');
    });

    // Routes khusus Admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });
});
