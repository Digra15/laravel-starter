{{-- Halaman edit pelanggan. Sama seperti tambah, cuma formnya sudah terisi data lama dan dikirim sebagai PUT. --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    {{-- HTML cuma kenal GET dan POST, jadi PUT dipalsukan lewat @method. Jangan dihapus. --}}
                    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">
                        @method('PUT')
                        @include('pelanggan._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
