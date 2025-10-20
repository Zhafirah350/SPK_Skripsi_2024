@extends('layouts.app')

@section('content')
<div class="w-full max-w-xl mx-auto mt-10 px-4">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Edit Kriteria</h2>

        <form action="{{ route('kriteria.update', $kriteria->id_kriteria) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="kode_kriteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode</label>
                <input type="text" name="kode_kriteria" id="kode_kriteria" value="{{ $kriteria->kode_kriteria }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                       required>
            </div>

            <div>
                <label for="nama_kriteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama</label>
                <input type="text" name="nama_kriteria" id="nama_kriteria" value="{{ $kriteria->nama_kriteria }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                       required>
            </div>

            <div>
                <label for="kategori" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                <input type="text" name="kategori" id="kategori" value="{{ $kriteria->kategori }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div>
            <div>
                <label for="rank" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rank</label>
                <input type="number" name="rank" id="rank" value="{{ $kriteria->rank }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                       required>
            </div>
            {{-- <div>
                <label for="bobot" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bobot</label>
                <input type="number" step="0.001" name="bobot" id="bobot" value="{{ $kriteria->bobot }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div> --}}

            {{-- <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="3"
                    class="w-full px-4 py-2 border rounded-md resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">{{ $kriteria->keterangan }}
                </textarea>
            </div> --}}

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('dashboard') }}"
                   class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                    ← Kembali
                </a>

                <button type="submit" style="background-color: #9d4597;"
                        class="text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
