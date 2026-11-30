<?php

// SEMENTARA. Hapus file ini dan baris require-nya di web.php saat modul lain digabung.

use Illuminate\Support\Facades\Route;

// Milik Modul 3
Route::view('/', 'home-sementara')->name('home');

Route::middleware('auth')->group(function () {
    // Milik Modul 2
    Route::get('/petugas/dashboard', fn () => 'Dashboard petugas (sementara)')->name('petugas.dashboard');
    Route::get('/mahasiswa/laporan', fn () => 'Laporan saya (sementara)')->name('mahasiswa.laporan.index');

    // Milik Modul 4
    Route::get('/mahasiswa/klaim', fn () => 'Klaim saya (sementara)')->name('mahasiswa.klaim.index');

    // Milik Modul 1: hapus baris ini di Commit 7
    Route::get('/profil', fn () => 'Profil (sementara)')->name('profil.edit');
});