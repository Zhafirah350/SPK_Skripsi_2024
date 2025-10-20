@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay agar teks tetap terbaca -->
    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten utama -->
    <div class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Hasil Perhitungan SMART</h2>

        <div x-data="{ open: false }">
    <!-- Tombol Hitung Ulang -->
    <button @click="open = true"
        class="text-white px-4 py-2 rounded transition" style="background-color: #372456;">
        Hitung Ulang SMART
    </button>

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

                <form method="POST" action="{{ route('nilai-peserta.hitung') }}">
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

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
            class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
            role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3" @click="show = false">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"><title>Close</title><path
                        d="M14.348 5.652a1 1 0 10-1.414-1.414L10 7.586 7.066 4.652a1 1 0 10-1.414 1.414L8.586 10l-2.934 2.934a1 1 0 101.414 1.414L10 12.414l2.934 2.934a1 1 0 001.414-1.414L11.414 10l2.934-2.934z" /></svg>
            </span>
        </div>
    @endif

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('nilai-peserta.hasil') }}" class="flex flex-wrap items-center gap-4 mb-6">
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            placeholder="Cari perusahaan..." 
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded w-full sm:w-1/3 dark:bg-gray-900 dark:text-white"
        />
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
            Cari Nama Perusahaan
        </button>
        <select name="kelas" class="px-4 py-2 border rounded dark:bg-gray-900 dark:text-white">
            <option value="">-- Semua Kelas --</option>
            @foreach($daftarKelas as $k)
                <option value="{{ $k->id_kelas }}" {{ request('kelas') == $k->id_kelas ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>

    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Filter</button>
    </form>

{{-- Tabel Data --}}
<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
        <table class="w-full min-w-[600px] text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
            <thead style="background-color: #372456;"
class="text-lg font-semibold text-white border-b border-purple-200 dark:border-gray-700 hover:bg-purple-50 dark:hover:bg-purple-700 transition">
            <tr>
                <th class="px-6 py-4 border-r border-gray-500 text-left">No</th>
                <th class="px-6 py-4 border-r border-gray-500 text-left">Perusahaan</th>
                <th class="px-6 py-4 border-r border-gray-500 text-left">Nomor WhatsApp</th>
                <th class="px-4 py-2 border-r border-gray-500 text-left">Kelas</th>
                <th class="px-4 py-2 border-r border-gray-500 text-left">Total Skor</th>
                <th class="px-4 py-2 border-r border-gray-500 text-left">Diskon (%)</th>
                <th class="px-4 py-2 text-left">Penjelasan Diskon</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-gray-600">
            @forelse($ranking as $row)
                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="px-6 py-4 text-base border-r border-gray-200 dark:border-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-base border-r border-gray-200 dark:border-gray-700">{{ $row['perusahaan'] }}</td>
                    <td class="px-4 py-2 text-base border-r border-gray-200 dark:border-gray-700">{{ $row['nomor_wa'] }}</td>
                    <td class="px-4 py-2 text-base border-r border-gray-200 dark:border-gray-700">{{ $row['kelas'] }}</td>
                    <td class="px-4 py-2 text-base border-r border-gray-200 dark:border-gray-700">{{ number_format($row['total_skor'], 3) }}</td>
                    <td class="px-4 py-2 text-base border-r border-gray-200 dark:border-gray-700">maks. {{ $row['diskon'] }}%</td>
                    <td class="px-4 py-2 text-base border-r border-gray-200 dark:border-gray-700">{{ $row['penjelasan_diskon'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        {{ $ranking->withQueryString()->links() }}
    </div>
</div>
</div>
@endsection
