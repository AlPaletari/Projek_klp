<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Rute Halaman Publik ---
Route::get('/', [PageController::class, 'welcome'])->name('welcome');

// --- Rute yang Memerlukan Login ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Halaman Statis
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
    Route::get('/menu', [PageController::class, 'menu'])->name('menu');

    // Rute Barang
    Route::resource('barang', BarangController::class);
    Route::get('/makanan', [BarangController::class, 'showMakanan'])->name('makanan');
    Route::get('/minuman', [BarangController::class, 'showMinuman'])->name('minuman');

    // Rute Pemesanan
    Route::get('/lihat-pesanan', [PemesananController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan/store', [PemesananController::class, 'store'])->name('pesanan.store');
    Route::delete('/pesanan/{id}', [PemesananController::class, 'destroy'])->name('pesanan.destroy');
    Route::post('/pesanan/{id}/approve', [PemesananController::class, 'aprove'])->name('pesanan.approve');

    // Rute Manajemen Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Rute Otentikasi ---
require __DIR__ . '/auth.php';
