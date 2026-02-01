<?php

use App\Http\Controllers\DonasiController;
use Illuminate\Support\Facades\Route;

// Rute untuk Halaman Beranda
Route::get('/', [DonasiController::class, 'beranda'])->name('home');

// Rute untuk Form Donasi
Route::get('/donasi/create', [DonasiController::class, 'create'])->name('donasi.create');

// Rute untuk Menyimpan Donasi
Route::post('/donasi', [DonasiController::class, 'store'])->name('donasi.store');

// Rute untuk Riwayat Donasi
Route::get('/donasi/riwayat', [DonasiController::class, 'daftarDonasi'])->name('donasi.history');

// Rute untuk index donasi (jika diperlukan)
Route::get('/donasi', [DonasiController::class, 'daftarDonasi'])->name('donasi.index');