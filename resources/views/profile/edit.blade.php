@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100">Profil Pengguna</h2>
    </div>

    <div class="space-y-6">
        {{-- Informasi Profil & Perbarui Password disusun horizontal --}}
        <div class="flex flex-row gap-16">
            {{-- Informasi Profil --}}
            <div class="w-full lg:w-1/2 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Informasi Profil</h3>
                <div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Perbarui Password --}}
            <div class="w-full lg:w-1/2 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Perbarui Password</h3>
                <div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Hapus Akun --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Hapus Akun</h3>
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
