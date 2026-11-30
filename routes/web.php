<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanKehilanganController;
use App\Http\Controllers\Petugas\BarangTemuanController;
use Illuminate\Support\Facades\Route;

// Publik & Landing Page (Modul 3)
Route::get('/', [KatalogController::class, 'index'])->name('landing');
Route::get('/barang-temuan/{id}', [KatalogController::class, 'show'])->name('barang-temuan.show');

// Mahasiswa (Modul 2)
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/laporan', [LaporanKehilanganController::class, 'indexMahasiswa'])->name('laporan.index');
    Route::post('/laporan', [LaporanKehilanganController::class, 'store'])->name('laporan.store');
    Route::put('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{laporanKehilangan}/ditemukan', [LaporanKehilanganController::class, 'tandaiDitemukan'])->name('laporan.ditemukan');
    Route::delete('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyMahasiswa'])->name('laporan.destroy');
});

// Petugas (Gabungan Modul 2 & Modul 3)
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Laporan Kehilangan (Modul 2)
    Route::get('/laporan-kehilangan', [LaporanKehilanganController::class, 'indexPetugas'])->name('laporan-kehilangan.index');
    Route::patch('/laporan-kehilangan/{laporanKehilangan}/status', [LaporanKehilanganController::class, 'updateStatus'])->name('laporan-kehilangan.status');
    Route::delete('/laporan-kehilangan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyPetugas'])->name('laporan-kehilangan.destroy');

    // Manajemen Barang Temuan (Modul 3)
    Route::resource('barang-temuan', BarangTemuanController::class)->except(['show']);
    Route::patch('barang-temuan/{barangTemuan}/dikembalikan', [BarangTemuanController::class, 'markDikembalikan'])
        ->name('barang-temuan.dikembalikan');
});
