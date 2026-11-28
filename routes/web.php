<?php

// Semua URL aplikasi ada di sini. Mau nambah halaman baru? Daftarkan di sini dulu, baru bikin controller dan viewnya.

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProfileController;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard cuma boleh dibuka setelah login (middleware auth) dan email terverifikasi.
// Breeze yang pasang middleware ini, jangan dilepas kalau tidak ada alasan kuat.
Route::get('/dashboard', function () {
    // Hitung di sini, jangan di Blade. Blade cuma tampil, tidak boleh query database.
    return view('dashboard', [
        'jumlahPelanggan' => Pelanggan::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Pelanggan, satu baris langsung jadi 6 route (index, create, store, edit, update, destroy).
    // Halaman detail (show) tidak dipakai, makanya di-except. Butuh nanti? Hapus saja ->except('show') nya.
    Route::resource('pelanggan', PelangganController::class)->except('show');
});

require __DIR__.'/auth.php';
