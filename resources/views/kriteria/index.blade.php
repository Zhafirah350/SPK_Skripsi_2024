@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay agar teks tetap terbaca -->
    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten utama -->
    <div class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Daftar Kriteria</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            Total Bobot: <span class="font-semibold">{{ number_format($totalBobot, 3) }}</span>
        </p>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            <span class="font-semibold">Benefit:</span> Kriteria yang semakin tinggi nilainya, semakin baik.<br>
            <span class="font-semibold">Cost:</span> Kriteria yang semakin rendah nilainya, semakin baik.
        </p>
        </div>
        <a href="{{ route('kriteria.create') }}" style="background-color: #9d4597;" class="text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah Kriteria
        </a>
    </div>

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                class="mb-6 bg-purple-100 border border-purple-400 text-purple-800 px-4 py-3 rounded relative"
                role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3" @click="show = false">
                    <svg class="fill-current h-6 w-6 text-purple-800" role="button" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20"><title>Close</title><path
                            d="M14.348 5.652a1 1 0 10-1.414-1.414L10 7.586 7.066 4.652a1 1 0 10-1.414 1.414L8.586 10l-2.934 2.934a1 1 0 101.414 1.414L10 12.414l2.934 2.934a1 1 0 001.414-1.414L11.414 10l2.934-2.934z" /></svg>
                </span>
            </div>
        @endif

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
        <table class="w-full min-w-[600px] text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
            <thead style="background-color: #372456;" class="text-lg font-semibold text-white border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <tr>
                    {{-- <th class="px-6 py-4 border-r border-gray-500 text-left">No.</th> --}}
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Kode</th>
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Nama</th>
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Kategori</th>
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Rank</th>
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Bobot</th>
                    <th class="px-6 py-4 border-r border-gray-500 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kriteria as $k)
                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    {{-- <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $loop->iteration }}</td> --}}
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->kode_kriteria }}</td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->nama_kriteria }}</td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->kategori }}</td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->rank }}</td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->bobot }}</td>
                    {{-- <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $k->keterangan }}</td> --}}
                    <td class="px-6 py-4 text-base">
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="{{ route('kriteria.edit', $k->id_kriteria) }}"
                               class="inline-block text-white px-3 py-2 rounded text-sm" style="background-color: rgba(14, 42, 165, 0.829);">
                                Edit
                            </a>

                            <div x-data="{ open: false }">
                                <button @click="open = true"
                                        class="inline-block bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-sm">
                                    Hapus
                                </button>

                                <div x-show="open"
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:leave="transition ease-in duration-200">
                                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md text-center">
                                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Konfirmasi Hapus</h2>
                                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                                            Apakah Anda yakin ingin menghapus kriteria <strong>{{ $k->nama_kriteria }}</strong>?
                                            Tindakan ini tidak bisa dibatalkan.
                                        </p>

                                        <div class="flex justify-center gap-4">
                                            <button @click="open = false"
                                                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                                Batal
                                            </button>

                                            <form action="{{ route('kriteria.destroy', $k->id_kriteria) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                        Belum ada kriteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
