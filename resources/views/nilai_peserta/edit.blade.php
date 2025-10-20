@extends('layouts.app')

@section('content')
<div class="w-full max-w-xl mx-auto mt-10 px-4">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Edit Nilai Peserta</h2>

        <form action="{{ route('nilai-peserta.update', ['id_perusahaan' => $perusahaan->id_perusahaan, 'id_kelas' => $id_kelas]) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Perusahaan --}}
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Nama Perusahaan
                </label>
                <input type="text" value="{{ $perusahaan->nama_perusahaan }}" disabled
                    class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded-md px-4 py-2 shadow-sm">
            </div>

            {{-- Kelas --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Kelas yang Diikuti
                </label>
                
                {{-- Tampilkan nama kelas secara readonly --}}
                <input type="text" value="{{ $kelas->nama_kelas }}" 
                    class="w-full px-4 py-2 border rounded-md bg-gray-100 dark:bg-gray-800 dark:border-gray-600 dark:text-white" 
                    readonly>
                
                {{-- Kirim id_kelas via hidden input --}}
                <input type="hidden" name="id_kelas" value="{{ $kelas->id_kelas }}">
            </div>


            {{-- Daftar Kriteria --}}
            @foreach ($kriteria as $k)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}
                    </label>
                    <select name="nilai[{{ $k->id_kriteria }}]" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
                        <option value="">-- Pilih Sub Kriteria --</option>
                        @foreach ($subKriteriaByKriteria[$k->id_kriteria] ?? [] as $sub)
                            @php
                                $currentNilai = $perusahaan->nilai
                                    ->where('id_kriteria', $k->id_kriteria)
                                    ->filter(fn($item) => $item->id_kelas == $id_kelas)
                                    ->first();
                                $currentSkor = $currentNilai->nilai ?? null;
                            @endphp
                            <option value="{{ $sub->id_sub_kriteria }}" {{ round($sub->skor, 3) == round($currentSkor, 3) ? 'selected' : '' }}>
                                {{ $sub->nama_sub_kriteria }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            {{-- Tombol --}}
            <div class="flex justify-between items-center pt-4">
                <a href="{{ url()->previous() }}"
                   class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                    ← Batal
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