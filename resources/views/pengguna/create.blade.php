@extends('layouts.app')

@section('content')
<div class="w-full max-w-xl mx-auto mt-10 px-4">
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Tambah Pengguna</h2>

        <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                <input type="text" name="name" id="name" required
                    class="w-full border rounded-md px-4 py-2 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" id="email" required
                    class="w-full border rounded-md px-4 py-2 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full border rounded-md px-4 py-2 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    class="w-full border rounded-md px-4 py-2 dark:bg-gray-900 dark:border-gray-600 dark:text-white">
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('pengguna.index') }}"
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

@push('styles')
    {{-- Reuse Select2 styles from nilai_peserta.create --}}
    <style>
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            background: none;
            border: none;
            width: 2rem;
            top: 50%;
            transform: translateY(-50%);
        }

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
            background-color: #ffffff;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            height: auto !important;
            color: black;
            font-size: 1rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #f3f4f6;
            line-height: 1.5rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            top: 0.5rem;
            right: 0.5rem;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        .select2-results__option {
            padding: 0.5rem 1rem;
            font-size: 1rem;
        }
    </style>
@endpush

@push('scripts')
<script>
    $(document).ready(function () {
        $('#role').select2({
            placeholder: "Pilih role pengguna",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
