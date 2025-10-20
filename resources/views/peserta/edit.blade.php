@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-10">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Edit Peserta</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded border border-green-400">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('peserta.update', $peserta) }}" method="POST" class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_peserta" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama</label>
            <input type="text" name="nama_peserta" id="nama_peserta"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                   value="{{ $peserta->nama_peserta }}" required>
        </div>

        <div class="mb-4">
            <label for="keterangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perusahaan</label>
            <input type="text" name="keterangan" id="keterangan"
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                   value="{{ $peserta->keterangan }}">
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('peserta.index') }}"
               class="mr-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                ← Kembali
            </a>

            {{-- <a href="{{ route('nilai-peserta.index') }}" class="mr-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Batal
            </a> --}}

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                Update
            </button>
        </div>
    </form>
</div>
@endsection

