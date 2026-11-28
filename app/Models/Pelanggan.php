<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Model Pelanggan, satu model satu tabel. Semua query pelanggan lewat sini, jangan query mentah di controller.
// Relasi ke Tagihan ditambah di sini nanti, waktu tabel tagihans sudah ada.

class Pelanggan extends Model
{
    use SoftDeletes;

    // Kolom yang boleh diisi lewat form. Kalau nambah kolom baru di migrasi, daftarkan juga di sini, kalau tidak formnya akan diam diam tidak tersimpan.
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'status',
    ];
}
