# Starter Template Laravel untuk Aplikasi Desa

Titik mulai setiap proyek web desa baru: koperasi RT, keuangan masjid, SPP sekolah, atau Air Kita versi hosting PHP murah. Copy template ini, ganti nama dan isi CRUD nya, selesai. Jangan mulai dari file kosong lagi.

Stack: Laravel 13, PHP 8.3, Blade + Breeze untuk auth, Tailwind CSS, SQLite bawaan untuk development.

## Isi template

- Auth login dan register (Breeze Blade, bawaan Laravel).
- Layout dashboard dengan sidebar, menu Dashboard dan Pelanggan.
- Satu CRUD contoh yang lengkap: Pelanggan (nama, alamat, no HP, status aktif atau nonaktif), dengan migrasi, model Eloquent, controller, Form Request, dan view Blade.
- Tes CRUD: `tests/Feature/PelangganCrudTest.php`, 4 tes, 13 assertion.
- Semua file dikasih komen Bahasa Indonesia gaya programmer. Baca komennya dulu sebelum ubah kodenya.

## Cara menjalankan

Syarat: PHP 8.3 atau lebih baru, Composer, Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka http://localhost:8000, klik Register, buat akun, lalu masuk ke dashboard. Database bawaan pakai SQLite, file `database/database.sqlite` sudah ada. Mau pakai MySQL? Ubah `DB_CONNECTION` dan kawan kawan di `.env`, lalu `php artisan migrate` ulang.

## Cara menyalin jadi proyek baru

```bash
cp -r starter-templates/laravel ~/proyek-baru
cd ~/proyek-baru
rm -rf .git
git init
```

Lalu ubah di `.env`: `APP_NAME` jadi nama proyek baru, dan `APP_URL` kalau sudah punya domain. Jalankan `php artisan key:generate` ulang supaya kunci aplikasi baru, jangan pakai kunci template. Terakhir `php artisan migrate` untuk bikin tabel dari nol.

Catatan: folder `vendor` dan `node_modules` tidak perlu dicopy, install ulang saja dengan `composer install` dan `npm install` di proyek baru.

## Resep 5 langkah menambah CRUD baru

Contoh: mau nambah CRUD Tagihan. Ikuti urutan ini, jangan loncat.

1. **Migrasi dan model.** `php artisan make:model Tagihan -m`, isi kolom di file migrasi, daftarkan kolom di `$fillable` model. Lalu `php artisan migrate`.
2. **Form Request.** `php artisan make:request SimpanTagihanRequest`, tulis semua aturan validasi di `rules()`, dan pesan error Bahasa Indonesia di `messages()`.
3. **Controller.** `php artisan make:controller TagihanController --resource`, lalu copy isi `PelangganController`, ganti nama model dan nama viewnya. Polanya sama persis.
4. **Route dan menu.** Tambah satu baris di `routes/web.php` di dalam grup `auth`: `Route::resource('tagihan', TagihanController::class)->except('show');` Lalu tambah satu link di sidebar `resources/views/layouts/app.blade.php`.
5. **View.** Copy folder `resources/views/pelanggan` jadi `resources/views/tagihan`, ganti field formnya di `_form.blade.php`. Lalu jalankan tes: `php artisan test --filter=TagihanCrudTest` setelah copy dan sesuaikan `PelangganCrudTest`.

## Struktur file penting

| File | Isi |
| --- | --- |
| `routes/web.php` | Semua URL aplikasi. Nambah halaman? Mulai dari sini. |
| `app/Models/Pelanggan.php` | Model dan kolom yang boleh diisi form. |
| `app/Http/Controllers/PelangganController.php` | Alur CRUD, cuma terima request dan lempar ke view. |
| `app/Http/Requests/SimpanPelangganRequest.php` | Semua aturan validasi dan pesan error. |
| `resources/views/layouts/app.blade.php` | Layout dashboard dan sidebar. |
| `resources/views/pelanggan/` | Daftar, form, tambah, edit. |

## Yang sudah diverifikasi di VM ini

- PHP 8.3.6 dan Composer 2.11.3 berhasil dipasang lewat apt dan installer resmi.
- Laravel 13.44.1 di-scaffold sungguhan dengan `composer create-project`, bukan struktur manual.
- Breeze Blade terpasang, aset Tailwind ter-build, migrasi jalan sampai tabel `pelanggans`.
- `php artisan test --filter=PelangganCrudTest`: 4 tes lolos, 13 assertion.
- Server `php artisan serve` dites lewat HTTP: halaman utama 200, halaman login 200, dashboard dan pelanggan tanpa login dilempar ke login (302).

## Batasan dan yang belum dites

- Belum dites deploy ke shared hosting. Sebelum deploy, cek PHP hosting minimal 8.3 dan arahkan domain ke folder `public`.
- Belum dites dengan MySQL, baru SQLite. Ganti `DB_CONNECTION` di `.env` kalau mau MySQL.
- Belum ada peran admin, petugas, dan pelanggan. Semua user yang login bisa buka semua menu. Tambah policy kalau proyek butuh peran.
- Verifikasi email Breeze aktif di route dashboard (`verified`), tapi pengiriman email belum dikonfigurasi. Di development, daftar saja langsung login.
