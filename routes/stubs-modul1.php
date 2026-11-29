<?php

// SEMENTARA. Hapus file ini dan baris require-nya di web.php saat modul lain digabung.

use Illuminate\Support\Facades\Route;

// Milik Modul 3, diganti HomeController saat digabung.
Route::view('/', 'home-sementara')->name('home');

// Milik Modul 1 sendiri: hapus dua baris ini di Commit 5 (saat AuthController masuk).
Route::get('/login', fn () => 'Halaman login (sementara)')->name('login');
Route::get('/register', fn () => 'Halaman daftar (sementara)')->name('register');