
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKehilanganController;
use App\Http\Controllers\KlaimController;
use App\Http\Controllers\LaporanController;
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

// Route Klaim Mahasiswa
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/klaim', [KlaimController::class, 'indexMahasiswa'])->name('klaim.index');
    Route::post('/klaim/{barangTemuan}', [KlaimController::class, 'store'])->name('klaim.store');
});

// Route Verifikasi Klaim dan Laporan Petugas
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/verifikasi-klaim', [KlaimController::class, 'indexPetugas'])->name('verifikasi-klaim.index');
    Route::get('/verifikasi-klaim/{klaim}', [KlaimController::class, 'show'])->name('verifikasi-klaim.show');
    Route::patch('/verifikasi-klaim/{klaim}/setujui', [KlaimController::class, 'setujui'])->name('verifikasi-klaim.setujui');
    Route::patch('/verifikasi-klaim/{klaim}/tolak', [KlaimController::class, 'tolak'])->name('verifikasi-klaim.tolak');
    Route::patch('/verifikasi-klaim/{klaim}/selesai', [KlaimController::class, 'selesai'])->name('verifikasi-klaim.selesai');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
