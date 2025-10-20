@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-10">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Edit Kelas</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded border border-green-400">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST"
          class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        @csrf
        @method('PUT')

        {{-- Kode Kelas --}}
        <div class="mb-4">
            <label for="kode_kelas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode Kelas</label>
            <input type="text" name="kode_kelas" id="kode_kelas"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                   value="{{ old('kode_kelas', $kelas->kode_kelas) }}" required>
        </div>

        {{-- Nama Kelas --}}
        <div class="mb-4">
            <label for="nama_kelas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kelas</label>
            <input type="text" name="nama_kelas" id="nama_kelas"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                   value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-between items-center">
            <a href="{{ route('dashboard') }}"
               class="mr-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                ← Back
            </a>

            <button type="submit" style="background-color: #9d4597;"
                    class="text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
