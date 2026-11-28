{{-- Dashboard. Angka di sini dikirim dari routes/web.php, jangan query dari Blade. --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            {{-- Kartu ringkasan. Mau nambah kartu baru (misal jumlah tagihan)? Kirim angkanya dari route dashboard, lalu copy kartu ini. --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500">Total Pelanggan</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $jumlahPelanggan }}</p>
                        <a href="{{ route('pelanggan.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat daftar pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
