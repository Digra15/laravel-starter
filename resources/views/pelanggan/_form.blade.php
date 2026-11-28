{{-- Form pelanggan, dipakai bareng oleh halaman tambah dan edit. --}}
{{-- Kalau mau nambah field, tambah di sini, di migrasi, di model $fillable, dan di Form Request. Empat tempat itu sepaket. --}}
@csrf

<div class="mb-4">
    <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
    {{-- old() biar kalau validasi gagal, isi yang sudah diketik tidak hilang. --}}
    <input type="text" name="nama" id="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('nama')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
    <textarea name="alamat" id="alamat" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    @error('alamat')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="no_hp" class="block text-sm font-medium text-gray-700">No HP</label>
    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('no_hp')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
    {{-- Dropdown status. Nilai yang tersimpan ikut $pelanggan kalau lagi edit, atau old() kalau validasi gagal. --}}
    <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="aktif" {{ old('status', $pelanggan->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="nonaktif" {{ old('status', $pelanggan->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    @error('status')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center gap-4">
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
    <a href="{{ route('pelanggan.index') }}" class="text-gray-600 hover:underline">Batal</a>
</div>
