@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Daftar Peserta</h2>
        <a href="{{ route('peserta.create') }}" style="background-color: #9d4597;" class="text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah Peserta
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-purple-600 border border-purple-400 text-white rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
        <table class="w-full min-w-[600px] text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
            <thead style="background-color: #372456;"
class="text-lg font-semibold text-white border-b border-purple-200 dark:border-gray-700 hover:bg-purple-50 dark:hover:bg-purple-700 transition">
                <tr>
                    <th class="px-6 py-4 border-r border-blue-500 text-left">No.</th>
                    <th class="px-6 py-4 border-r border-blue-500 text-left">Nama</th>
                    <th class="px-6 py-4 border-r border-blue-500 text-left">Perusahaan</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peserta as $p)
                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $p->nama_peserta }}</td>
                    <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $p->keterangan }}</td>
                    <td class="px-6 py-4 text-base">
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="{{ route('peserta.edit', $p->id_peserta) }}"
                               class="inline-block text-white px-3 py-2 rounded text-sm" style="background-color: rgba(14, 42, 165, 0.829);">
                            Edit
                            </a>
                            <!-- Hapus tombol dan modal dalam satu scope Alpine -->
                            <div x-data="{ open: false }">
                                <!-- Tombol Hapus -->
                                <button @click="open = true"
                                        class="inline-block bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-sm">
                                    Hapus
                                </button>

                                <!-- Modal Konfirmasi -->
                                <div x-show="open"
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:leave="transition ease-in duration-200">
                                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md text-center">
                                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Konfirmasi Hapus</h2>
                                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                                            Apakah Anda yakin ingin menghapus <strong>{{ $p->nama_peserta }}</strong>?
                                            Tindakan ini tidak bisa dibatalkan.
                                        </p>

                                        <div class="flex justify-center gap-4">
                                            <button @click="open = false"
                                                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                                Batal
                                            </button>

                                            <form action="{{ route('peserta.destroy', $p->id_peserta) }}" method="POST">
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
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada peserta.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
