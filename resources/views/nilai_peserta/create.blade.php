@extends('layouts.app')

@section('content')
<div class="w-full max-w-xl mx-auto mt-10 px-4">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Input Nilai Peserta</h2>

        <form action="{{ route('nilai-peserta.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Tampilkan nama kelas (readonly) --}}
<div class="mb-6">
    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">
        Kelas
    </label>
    <div class="relative">
        <input type="text"
               value="{{ $kelas->nama_kelas }}"
               readonly
               class="w-full px-4 py-2 text-gray-800 dark:text-white bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 cursor-not-allowed">
        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
        </div>
    </div>
</div>


{{-- Kirimkan id_kelas sebagai hidden field --}}
<input type="hidden" name="id_kelas" value="{{ $kelas->id_kelas }}">

            <div class="mb-4">
                <label for="id_perusahaan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Perusahaan</label>
                <select name="id_perusahaan" id="id_perusahaan" required
                    class="select2 w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach($perusahaan as $p)
                        <option value="{{ $p->id_perusahaan }}">{{ $p->nama_perusahaan }}</option>
                    @endforeach
                </select>
            </div>

            {{-- <div class="mb-4">
                <label for="id_kelas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas yang Diikuti</label>
                <select name="id_kelas" id="id_kelas" required
                    class="select2 w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div> --}}


            @foreach($kriteria as $k)
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ $k->nama_kriteria }} ({{ $k->kode_kriteria }})
                </label>

                @if(strtolower($k->tipe) === 'string')
                    <select name="nilai[{{ $k->id_kriteria }}]" class="w-full border rounded px-3 py-2 dark:bg-gray-900" required>
                        <option value="">-- Pilih Nilai --</option>
                        @foreach($k->sub_kriteria as $sub)
                            <option value="{{ $sub->id_sub_kriteria }}">{{ $sub->nama_sub_kriteria }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="number" step="0.001" name="nilai[{{ $k->id_kriteria }}]" class="w-full border rounded px-3 py-2 dark:bg-gray-900" required>
                @endif
            </div>
            @endforeach

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('kelas.detail', ['id' => $id_kelas]) }}"
                   class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                    ← Back
                </a>

                <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Hilangkan panah bawaan Select2 */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        background: none;
        border: none;
        width: 2rem;
        top: 50%;
        transform: translateY(-50%);
    }

    /* Tambahkan panah dengan inline SVG agar mirip Tailwind */
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: block;
        width: 100%;
        height: 78%;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 20 20' fill='none' stroke='%23a1a1aa' stroke-width='1.5' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 1rem;
        border: none;
    }

    .select2-container--default .select2-selection--single {
        background-color: #ffffff; /* dark:bg-gray-900 */
        border: 1px solid #4b5563; /* dark:border-gray-600 */
        border-radius: 0.375rem;   /* rounded-md */
        padding: 0.5rem 1rem;      /* py-2 px-4 */
        height: auto !important;
        color: black;               /* text-white */
        font-size: 1rem;           /* text-base */
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f3f4f6; /* lighter text-gray-100 */
        line-height: 1.5rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        top: 0.5rem;
        right: 0.5rem;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        outline: 2px solid #3b82f6; /* focus:ring-blue-500 */
        outline-offset: 2px;
    }

    /* Untuk mengatur dropdown hasil */
    .select2-results__option {
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }
</style>
@endpush


@push('scripts')
<script>
    $(document).ready(function() {
        $('#id_perusahaan').select2({
            placeholder: "Cari nama perusahaan",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
