@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay agar teks tetap terbaca -->
    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten utama -->
    <div class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Daftar Perusahaan</h2>
            <a href="{{ route('perusahaan.create') }}" style="background-color: #9d4597;" class="text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Perusahaan
            </a>
        </div>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('perusahaan.index') }}" class="mb-6">
            <div class="flex items-center gap-4">
                <input type="text" name="search" placeholder="Cari perusahaan..." value="{{ request('search') }}"
                       class="w-full md:w-1/3 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md">
                    Cari
                </button>
            </div>
        </form>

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
                <thead style="background-color: #372456;"
                    class="text-lg font-semibold text-white border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <tr>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">No.</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Kode</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Nama</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Nomor WhatsApp</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perusahaan as $p)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $p->kode_perusahaan }}</td>
                        <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $p->nama_perusahaan }}</td>
                        <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $p->nomor_wa }}</td>
                        <td class="px-6 py-4 text-base">
                            <div class="flex flex-wrap justify-center gap-4">
                                <a href="{{ route('perusahaan.edit', $p->id_perusahaan) }}"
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
                                                Apakah Anda yakin ingin menghapus <strong>{{ $p->nama_perusahaan }}</strong>?
                                                Tindakan ini tidak bisa dibatalkan.
                                            </p>

                                            <div class="flex justify-center gap-4">
                                                <button @click="open = false"
                                                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                                    Batal
                                                </button>

                                                <form action="{{ route('perusahaan.destroy', $p->id_perusahaan) }}" method="POST">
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
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada perusahaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                {{ $perusahaan->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection
