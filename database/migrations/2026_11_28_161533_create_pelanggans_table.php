<?php

// Migrasi ini bikin tabel pelanggans. Satu tabel satu entitas, jangan campur aduk.
// Mau nambah kolom? Bikin migrasi baru, jangan edit file ini kalau sudah jalan di server.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            // Nama pelanggan, wajib diisi. Batas 100 karakter biar tidak kepanjangan di tabel.
            $table->string('nama', 100);
            // Alamat boleh kosong, soalnya kadang pelanggan cuma kasih nomor HP.
            $table->text('alamat')->nullable();
            // Nomor HP disimpan sebagai teks, bukan angka. Nomor HP bisa diawali 0 atau +, kalau angka nanti 0 di depan hilang.
            $table->string('no_hp', 20);
            // Status cuma dua pilihan, aktif atau nonaktif. Pelanggan nonaktif tetap tersimpan, cuma tidak ikut dihitung di tagihan.
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            // Soft delete: data yang dihapus masih bisa dipulihkan dari database. Jangan pakai hapus permanen di sini.
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
