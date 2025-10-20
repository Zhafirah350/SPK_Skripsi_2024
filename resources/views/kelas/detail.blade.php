@extends('layouts.app')

@php
    $getSubNama = function($subKriteriaMap, $idKriteria, $nilai) {
        $formatted = number_format($nilai, 3);
        return $subKriteriaMap[$idKriteria][$formatted]->nama_sub_kriteria ?? '-';
    };
@endphp

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten utama -->
    <div x-data="{ open: false }" class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
        
        <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
            <!-- Tombol Kembali -->
            <a href="{{ route('dashboard') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                ←
            </a>

            <!-- Judul -->
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white text-center flex-1">
                Detail Kelas - {{ $kelas->nama_kelas }}
            </h2>

            <!-- Tombol Aksi: Reload + Tambah Nilai -->
            <div class="flex gap-4">
                <!-- Tombol Reload -->
                <button @click="open = true"
                        class="text-white px-4 py-2 rounded transition flex items-center gap-1"
                        style="background-color: #372456;">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor"
                        class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 12a7.5 7.5 0 0112.708-5.303m0 0V3.75m0 2.947h-2.948
                                m6.24 6.053a7.5 7.5 0 01-12.708 5.303m0 0v2.947m0-2.947h2.948" />
                    </svg>
                </button>

                <!-- Tombol Tambah Nilai -->
                <a href="{{ route('nilai-peserta.create', ['id_kelas' => $kelas->id_kelas]) }}"
                class="text-white px-4 py-2 rounded text-base flex items-center gap-1"
                style="background-color: #603984;">
                    <span class="text-sm">+ Nilai</span>
                </a>
            </div>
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
        
        <div style="background-color: #f6edff;" class="dark:bg-gray-800 shadow-md rounded-lg overflow-auto">
            <table class="w-full min-w-[600px] text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                <thead style="background-color: #372456;" class="text-base font-semibold text-white border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Rank</th>
                        <th class="px-6 py-4 border-r border-gray-500">Nama Perusahaan</th>
                        <th class="px-6 py-4 border-r border-gray-500">No. WA</th>
                        @foreach ($kriteria as $k)
                            <th class="px-6 py-4 border-r border-gray-500">{{ $k->nama_kriteria }}</th>
                        @endforeach
                        {{-- <th class="px-6 py-4 border-r border-gray-500 text-center">Total Skor</th> --}}
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Diskon (%)</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $kelasPerusahaan = $kelasPerusahaan->sortBy(function ($kp) use ($rankingPeserta) {
                            return $rankingPeserta[$kp->id_perusahaan]->peringkat ?? PHP_INT_MAX;
                        })->values();
                    @endphp

                    @forelse ($kelasPerusahaan as $kp)
                        @php
                            $idPerusahaan = $kp->id_perusahaan;
                            $ranking = $rankingPeserta[$idPerusahaan] ?? null;
                            $rank = $ranking?->peringkat;
                        @endphp
                        <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 text-center text-lg border-r dark:border-gray-600">
                                @if ($rank == 1)
                                    🥇
                                @elseif ($rank == 2)
                                    🥈
                                @elseif ($rank == 3)
                                    🥉
                                @else
                                    {{ $rank ?? '-' }}
                                @endif
                            </td>
                            <td class="px-6 py-4 border-r dark:border-gray-600 text-base">{{ $kp->perusahaan->nama_perusahaan }}</td>
                            <td class="px-6 py-4 border-r dark:border-gray-600 text-base text-center">
                                {{ $kp->perusahaan->nomor_wa ?? '-' }}
                            </td>
                            @foreach ($kriteria as $k)
                                @php
                                    $nilai = $nilaiTersusun[$kp->id_perusahaan][$k->id_kriteria] ?? null;
                                    $formatted = !is_null($nilai) ? number_format($nilai, 3) : null;

                                    $namaSub = $formatted && isset($subKriteriaMap[$k->id_kriteria][$formatted])
                                        ? $subKriteriaMap[$k->id_kriteria][$formatted]->nama_sub_kriteria
                                        : '-';
                                @endphp
                                <td class="px-6 py-4 border-r dark:border-gray-600 text-base">{{ $namaSub }}</td>
                            @endforeach
                            <td class="px-6 py-4 text-center border-r dark:border-gray-600 text-base">
                                {{ $ranking?->diskon !== null ? number_format($ranking->diskon, 2) . '%' : '-' }}
                            </td>

                            <td class="px-6 py-4 text-base">
                                <div class="flex flex-wrap justify-center gap-4">
                                    <a href="{{ route('kelas.detailSmart', [$kelas->id_kelas, $kp->perusahaan->id_perusahaan]) }}"
                                    class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded text-sm">
                                    More
                                    </a>
                                    <a href="{{ route('nilai-peserta.edit', ['id_kelas' => $kelas->id_kelas, 'id_perusahaan' => $kp->id_perusahaan]) }}"
                                    class="inline-block text-white px-3 py-2 rounded text-sm" style="background-color: rgba(14, 42, 165, 0.829);">
                                        Edit
                                    </a>
                                    <div x-data="{ open: false, namaPerusahaan: '', namaKelas: '' }">
                                        <button @click="open = true; namaPerusahaan = '{{ $kp->perusahaan->nama_perusahaan }}'; namaKelas = '{{ $kelas->nama_kelas }}'"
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
                                                    Apakah Anda yakin ingin menghapus skor nilai untuk
                                                    <strong x-text="namaPerusahaan"></strong> di kelas
                                                    <strong x-text="namaKelas"></strong>?<br>
                                                    Tindakan ini tidak bisa dibatalkan.
                                                </p>

                                                <div class="flex justify-center gap-4">
                                                    <button @click="open = false"
                                                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('nilai-peserta.destroy', ['id_kelas' => $kelas->id_kelas, 'id_perusahaan' => $kp->id_perusahaan]) }}" method="POST">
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
                            <td colspan="{{ 2 + $kriteria->count() + 2 }}" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Modal Konfirmasi -->
<div x-show="open"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
     x-transition:enter="transition ease-out duration-300"
     x-transition:leave="transition ease-in duration-200">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md text-center">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Konfirmasi Perhitungan Ulang</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-6">
            Apakah Anda yakin ingin menghitung ulang semua skor SMART?
            Tindakan ini akan memperbarui seluruh perhitungan berdasarkan data terbaru.
        </p>

        <div class="flex justify-center gap-4">
            <button @click="open = false"
                    class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded">
                Batal
            </button>

            <form 
                method="POST" 
                action="{{ route('nilai-peserta.hitung', ['id_kelas' => $kelas->id_kelas]) }}">
                @csrf
                <button type="submit"
                        class="text-white px-4 py-2 rounded" style="background-color: #372456;">
                    Ya, Hitung Ulang
                </button>
            </form>
        </div>
    </div>
</div>
</div>
</div>
@endsection
