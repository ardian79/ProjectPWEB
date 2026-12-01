<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KlaimController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKehilanganController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\Petugas\BarangTemuanController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Publik & Landing Page (Modul 3)
Route::get('/', [KatalogController::class, 'index'])->name('home');
Route::get('/barang-temuan/{id}', [KatalogController::class, 'show'])->name('barang-temuan.show');

// Guest / Auth (Modul 1)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated General (Modul 1)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Mahasiswa (Modul 2 & Modul 4)
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/laporan', [LaporanKehilanganController::class, 'indexMahasiswa'])->name('laporan.index');
    Route::post('/laporan', [LaporanKehilanganController::class, 'store'])->name('laporan.store');
    Route::put('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{laporanKehilangan}/ditemukan', [LaporanKehilanganController::class, 'tandaiDitemukan'])->name('laporan.ditemukan');
    Route::delete('/laporan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyMahasiswa'])->name('laporan.destroy');

    Route::get('/klaim', [KlaimController::class, 'indexMahasiswa'])->name('klaim.index');
    Route::post('/klaim/{barangTemuan}', [KlaimController::class, 'store'])->name('klaim.store');
    Route::delete('/klaim/{klaim}', [KlaimController::class, 'destroyMahasiswa'])->name('klaim.destroy');
});

// Petugas (Modul 1, 2, 3, & 4)
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Kategori (Modul 1)
    Route::resource('kategori', KategoriController::class)->except(['show']);

    // Manajemen Barang Temuan (Modul 3)
    Route::resource('barang-temuan', BarangTemuanController::class)->except(['show']);
    Route::patch('barang-temuan/{barangTemuan}/dikembalikan', [BarangTemuanController::class, 'markDikembalikan'])
        ->name('barang-temuan.dikembalikan');

    // Manajemen Laporan Kehilangan (Modul 2)
    Route::get('/laporan-kehilangan', [LaporanKehilanganController::class, 'indexPetugas'])->name('laporan-kehilangan.index');
    Route::patch('/laporan-kehilangan/{laporanKehilangan}/status', [LaporanKehilanganController::class, 'updateStatus'])->name('laporan-kehilangan.status');
    Route::delete('/laporan-kehilangan/{laporanKehilangan}', [LaporanKehilanganController::class, 'destroyPetugas'])->name('laporan-kehilangan.destroy');

    // Verifikasi Klaim (Modul 4)
    Route::get('/verifikasi-klaim', [KlaimController::class, 'indexPetugas'])->name('verifikasi-klaim.index');
    Route::get('/verifikasi-klaim/{klaim}', [KlaimController::class, 'show'])->name('verifikasi-klaim.show');
    Route::patch('/verifikasi-klaim/{klaim}/setujui', [KlaimController::class, 'setujui'])->name('verifikasi-klaim.setujui');
    Route::patch('/verifikasi-klaim/{klaim}/tolak', [KlaimController::class, 'tolak'])->name('verifikasi-klaim.tolak');
    Route::patch('/verifikasi-klaim/{klaim}/selesai', [KlaimController::class, 'selesai'])->name('verifikasi-klaim.selesai');

    // Manajemen Pengguna & Laporan Statistik (Modul 1 & 4)
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::patch('/pengguna/{user}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('pengguna.toggle-status');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
