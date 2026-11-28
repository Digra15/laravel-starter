<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Semua aturan validasi pelanggan tinggal di sini, jangan di controller.
// Controller cuma panggil $request->validated(), sisanya sudah bersih.

class SimpanPelangganRequest extends FormRequest
{
    // Izin: true karena route sudah dikunci middleware auth di routes/web.php.
    // Kalau nanti ada peran (admin, petugas, pelanggan), cek perannya di sini.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    // Pesan error Bahasa Indonesia, biar user tidak bingung lihat pesan bawaan Inggris.
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ];
    }
}
