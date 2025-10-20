@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-10">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Detail Nilai - {{ $perusahaan->nama_perusahaan }}</h2>

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white">
                <tr>
                    <th class="px-4 py-2 border">Kriteria</th>
                    <th class="px-4 py-2 border">Nilai</th>
                    <th class="px-4 py-2 border">Utility</th>
                    <th class="px-4 py-2 border">Bobot</th>
                    <th class="px-4 py-2 border">Bobot × Utility</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kriteria as $k)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2 border">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}</td>
                        <td class="px-4 py-2 border">{{ number_format($tahapan['nilai_asli'][$k->id_kriteria] ?? 0, 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($tahapan['utility'][$k->id_kriteria] ?? 0, 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($k->bobot, 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($tahapan['utility_berbobot'][$k->id_kriteria] ?? 0, 3) }}</td>
                    </tr>
                @endforeach
                <tr class="bg-blue-50 dark:bg-blue-900 font-bold">
                    <td colspan="4" class="px-4 py-2 border">Total Skor</td>
                    <td class="px-4 py-2 border">{{ number_format($tahapan['total_skor'], 3) }}</td>
                </tr>
            </tbody>
        </table>
        <div class="mt-6">
            <a href="{{ route('nilai-peserta.index', ['id_kelas' => $kelas->id]) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
