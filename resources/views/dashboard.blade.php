@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900 shadow-sm sm:rounded-lg p-4"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay agar konten tetap terbaca -->
    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten dashboard -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 py-10">
        {{-- <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6"> --}}
            <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">Dashboard</h2>
            <p class="mb-2 text-gray-600 dark:text-gray-400">Selamat datang, <span class="font-semibold text-blue-700 dark:text-blue-300">{{ Auth::user()->name }}</span>! 🎉</p>
            <p class="mb-6 text-gray-600 dark:text-gray-400">{{ __("You're logged in!") }}</p>

            @include('kelas.partials.table')

            {{-- <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('perusahaan.index') }}" class="bg-sarastya-dark p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Perusahaan</div>
                    <div class="text-lg font-semibold">{{ $jumlahPerusahaan }}</div>
                    <div class="mt-1 text-xs opacity-80">Total Perusahaan Terdaftar</div>
                </a>

                <a href="{{ route('kelas.index') }}" class="bg-slate-600 p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Kelas</div>
                    <div class="text-lg font-semibold">{{ $jumlahKelas }}</div>
                    <div class="mt-1 text-xs opacity-80">Total Kelas Tersedia</div>
                </a>

                <a href="{{ route('kriteria.index') }}" class="bg-sarastya-accent p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Kriteria</div>
                    <div class="text-lg font-semibold">{{ $jumlahKriteria }}</div>
                    <div class="mt-1 text-xs opacity-80">Total Kriteria Digunakan</div>
                </a>

                <a href="{{ route('sub-kriteria.index') }}" class="bg-purple-600 p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Subkriteria</div>
                    <div class="text-lg font-semibold">{{ $jumlahSubKriteria }}</div>
                    <div class="mt-1 text-xs opacity-80">Total Subkriteria</div>
                </a>

                <a href="{{ route('nilai-peserta.index') }}" class="bg-pink-600 p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Nilai Peserta</div>
                    <div class="text-lg font-semibold">{{ $jumlahNilai }}</div>
                    <div class="mt-1 text-xs opacity-80">Total Nilai Tercatat</div>
                </a>

                <a href="{{ route('nilai-peserta.hasil') }}" class="bg-sarastya-primary p-4 text-white rounded-md shadow hover:scale-105 transition-transform duration-200">
                    <div class="text-base font-bold mb-1">Hasil Akhir</div>
                    <div class="text-xs opacity-90">Lihat hasil perhitungan peserta</div>
                </a>
            </div> --}}
        </div>
    </div>
</div>
@endsection