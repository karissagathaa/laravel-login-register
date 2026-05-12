<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController; // WAJIB TAMBAH BARIS INI [cite: 396]
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Menampilkan daftar user
Route::resource('users', UserController::class); // [cite: 497]

// Rute Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); // [cite: 541, 588]

// TAMBAHKAN BLOK INI agar navigasi profil tidak error lagi
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// WAJIB ADA DI BARIS PALING BAWAH
require __DIR__.'/auth.php'; // [cite: 538]