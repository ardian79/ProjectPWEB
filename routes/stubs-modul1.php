<?php

// SEMENTARA. Hapus file ini dan baris require-nya di web.php saat modul lain digabung.

use Illuminate\Support\Facades\Route;

// Milik Modul 3
Route::view('/', 'home-sementara')->name('home');

Route::middleware(['auth', 'role:petugas'])->group(function () {
    // Milik Modul 2
    Route::get('/petugas/dashboard', fn () => 'Dashboard petugas (sementara)')->name('petugas.dashboard');
    Route::get('/petugas/laporan-kehilangan', fn () => 'Laporan kehilangan (sementara)')->name('petugas.laporan-kehilangan.index');

    // Milik Modul 3
    Route::get('/petugas/barang-temuan', fn () => 'Barang temuan (sementara)')->name('petugas.barang-temuan.index');

    // Milik Modul 4
    Route::get('/petugas/verifikasi-klaim', fn () => 'Verifikasi klaim (sementara)')->name('petugas.verifikasi-klaim.index');
    Route::get('/petugas/laporan', fn () => 'Laporan (sementara)')->name('petugas.laporan.index');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    // Milik Modul 2
    Route::get('/mahasiswa/laporan', fn () => 'Laporan saya (sementara)')->name('mahasiswa.laporan.index');

    // Milik Modul 4
    Route::get('/mahasiswa/klaim', fn () => 'Klaim saya (sementara)')->name('mahasiswa.klaim.index');
});