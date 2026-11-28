<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanPelangganRequest;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Controller ini cuma urus alur: terima request, panggil model, lempar ke view.
// Jangan taruh rumus atau hitung hitungan di sini, itu urusan service atau model.
// Pola di bawah ini dipakai ulang untuk semua CRUD lain. Copy file ini, ganti nama modelnya, selesai.

class PelangganController extends Controller
{
    // Daftar pelanggan, 20 baris per halaman. latest() biar yang baru daftar muncul di atas.
    public function index(): View
    {
        $pelanggans = Pelanggan::latest()->paginate(20);

        return view('pelanggan.index', compact('pelanggans'));
    }

    // Form tambah pelanggan. Formnya ada di pelanggan/_form.blade.php, dipakai bareng sama form edit.
    public function create(): View
    {
        return view('pelanggan.create');
    }

    // Simpan pelanggan baru. validated() sudah bersih, langsung masuk ke database.
    public function store(SimpanPelangganRequest $request): RedirectResponse
    {
        Pelanggan::create($request->validated());

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Pelanggan baru berhasil ditambahkan.');
    }

    // Form edit. Route model binding: Laravel otomatis cari pelanggan dari ID di URL, kalau tidak ada langsung 404.
    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Update pelanggan. Sama seperti store, cuma yang diubah data lama.
    public function update(SimpanPelangganRequest $request, Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->update($request->validated());

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Data pelanggan berhasil diubah.');
    }

    // Hapus pelanggan. Ini soft delete, datanya masih ada di database dan bisa dipulihkan.
    // Kalau mau hapus permanen, pakai $pelanggan->forceDelete(), tapi pikir dua kali dulu.
    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Pelanggan berhasil dihapus.');
    }
}
