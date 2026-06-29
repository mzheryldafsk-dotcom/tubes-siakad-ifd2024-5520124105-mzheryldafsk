<?php

use App\Http\Controllers\{DashboardController, DosenController, MahasiswaController, MataKuliahController, JadwalController, KrsController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

// Auth routes (from Breeze - keep as is)
require __DIR__.'/auth.php';

// After login redirect
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin only routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('dosen', DosenController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MataKuliahController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::get('krs', [KrsController::class, 'adminIndex'])->name('krs.index');
});

// Mahasiswa only routes
Route::middleware(['auth', 'role:mahasiswa'])->name('mahasiswa.')->group(function () {
    Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
    Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
    Route::get('/krs/export-pdf', [KrsController::class, 'exportPdf'])->name('krs.export-pdf');
    Route::delete('/krs/{id}', [KrsController::class, 'destroy'])->name('krs.destroy');
    Route::get('/jadwal', [JadwalController::class, 'mahasiswaIndex'])->name('jadwal.index');
});
