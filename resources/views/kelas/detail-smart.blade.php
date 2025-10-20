@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8 py-10">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">
        Detail Perhitungan SMART - {{ $perusahaan->nama_perusahaan }} di Kelas {{ $kelas->nama_kelas }}
    </h2>

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white">
                <tr>
                    <th class="px-4 py-2 border">Kriteria</th>
                    <th class="px-4 py-2 border">Nilai</th>
                    <th class="px-4 py-2 border">Normalisasi</th>
                    <th class="px-4 py-2 border">Bobot</th>
                    <th class="px-4 py-2 border">Bobot × Normalisasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($smartDetail as $row)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2 border">{{ $row['kriteria'] }}</td>
                        <td class="px-4 py-2 border">{{ number_format($row['nilai'], 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($row['normalisasi'], 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($row['bobot'], 3) }}</td>
                        <td class="px-4 py-2 border">{{ number_format($row['bobot_normalisasi'], 3) }}</td>
                    </tr>
                @endforeach
                <tr class="bg-blue-50 dark:bg-blue-900 font-bold">
                    <td colspan="4" class="px-4 py-2 border">Total Skor SMART</td>
                    <td class="px-4 py-2 border">{{ number_format($totalSkor, 3) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('kelas.detail', $kelas->id_kelas) }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                ← Kembali ke Detail Kelas
            </a>
        </div>
    </div>
</div>
@endsection
