<?php

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Petugas\BarangTemuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('landing');
Route::get('/barang-temuan/{id}', [KatalogController::class, 'show'])->name('barang-temuan.show');

Route::prefix('petugas')->name('petugas.')->group(function () {
    Route::resource('barang-temuan', BarangTemuanController::class)->except(['show']);
    Route::patch('barang-temuan/{barangTemuan}/dikembalikan', [BarangTemuanController::class, 'markDikembalikan'])
        ->name('barang-temuan.dikembalikan');
});
