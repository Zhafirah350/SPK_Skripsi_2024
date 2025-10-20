@extends('layouts.app')

@section('content')
<div class="w-full max-w-xl mx-auto mt-10 px-4">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Tambah Kriteria</h2>

        <form action="{{ route('kriteria.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="nama_kriteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama</label>
                <input type="text" name="nama_kriteria" id="nama_kriteria"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                       required>
            </div>

            <div>
                <label for="kategori" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                <select name="kategori" id="kategori"
                        class="w-full px-4 py-2 border rounded-md dark:bg-gray-900 dark:border-gray-600 dark:text-white">
                    <option value="Benefit">Benefit</option>
                    <option value="Cost">Cost</option>
                </select>
            </div>
            
            <div>
                <label for="rank" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rank</label>
                <input type="number" name="rank" id="rank"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                       required>
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('dashboard') }}"
                   class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
