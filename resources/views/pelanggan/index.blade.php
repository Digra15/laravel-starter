{{-- Daftar pelanggan. Tabel di sini cuma tampil, semua data sudah disiapkan controller. --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Pesan sukses muncul setelah tambah, edit, atau hapus. Dikirim controller lewat ->with('sukses', ...). --}}
            @if (session('sukses'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('sukses') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Daftar Pelanggan</h3>
                        <a href="{{ route('pelanggan.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Tambah Pelanggan</a>
                    </div>

                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Nama</th>
                                <th class="py-2">No HP</th>
                                <th class="py-2">Status</th>
                                <th class="py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse biar kalau data kosong langsung tampil pesan, tidak perlu if di luar. --}}
                            @forelse ($pelanggans as $pelanggan)
                                <tr class="border-b">
                                    <td class="py-2">
                                        {{ $pelanggan->nama }}
                                        <span class="block text-sm text-gray-500">{{ $pelanggan->alamat }}</span>
                                    </td>
                                    <td class="py-2">{{ $pelanggan->no_hp }}</td>
                                    <td class="py-2">
                                        {{-- Badge status. Mau nambah status baru? Tambah di enum migrasi dan di Form Request. --}}
                                        <span class="px-2 py-1 text-xs rounded {{ $pelanggan->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                            {{ $pelanggan->status }}
                                        </span>
                                    </td>
                                    <td class="py-2 text-right space-x-2">
                                        <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        {{-- Tombol hapus pakai form, bukan link. Hapus itu aksi berbahaya, harus POST + DELETE + token CSRF. --}}
                                        <form action="{{ route('pelanggan.destroy', $pelanggan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada pelanggan. Klik "Tambah Pelanggan" di atas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Link halaman 1, 2, 3. Otomatis dari paginate(20) di controller. --}}
                    <div class="mt-4">
                        {{ $pelanggans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
