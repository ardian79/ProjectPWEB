<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKehilanganController;
use Illuminate\Support\Facades\Route;

Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/laporan', [LaporanKehilanganController::class, 'indexMahasiswa'])->name('laporan.index');
    Route::post('/laporan', [LaporanKehilanganController::class, 'store'])->name('laporan.store');
    Route::put('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{laporanKehilangan}/ditemukan', [LaporanKehilanganController::class, 'tandaiDitemukan'])->name('laporan.ditemukan');
    Route::delete('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyMahasiswa'])->name('laporan.destroy');
});

Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan-kehilangan', [LaporanKehilanganController::class, 'indexPetugas'])->name('laporan-kehilangan.index');
    Route::patch('/laporan-kehilangan/{laporanKehilangan}/status', [LaporanKehilanganController::class, 'updateStatus'])->name('laporan-kehilangan.status');
    Route::delete('/laporan-kehilangan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyPetugas'])->name('laporan-kehilangan.destroy');
});
