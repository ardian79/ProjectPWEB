
<?php

use App\Http\Controllers\KlaimController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Klaim Mahasiswa
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/klaim', [KlaimController::class, 'indexMahasiswa'])->name('klaim.index');
    Route::post('/klaim/{barangTemuan}', [KlaimController::class, 'store'])->name('klaim.store');
    Route::delete('/klaim/{klaim}', [KlaimController::class, 'destroyMahasiswa'])->name('klaim.destroy');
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
