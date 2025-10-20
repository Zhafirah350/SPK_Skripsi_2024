@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-no-repeat bg-contain bg-center text-gray-900 dark:text-white bg-white dark:bg-gray-900"
     style="background-image: url('{{ asset('images/logo1.png') }}');">

    <div class="absolute inset-0 bg-white/70 dark:bg-gray-900/60 z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Data Pengguna</h2>
            <a href="{{ route('pengguna.create') }}"
               style="background-color: #9d4597;" class="text-white px-4 py-2 rounded-md transition duration-200">
                + Tambah Pengguna
            </a>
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

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <table class="w-full min-w-[600px] text-sm text-left text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                <thead style="background-color: #372456;" class="text-lg font-semibold text-white border-b border-purple-200 dark:border-gray-700 hover:bg-purple-50 dark:hover:bg-purple-700 transition">
                    <tr>
                        <th class="px-6 py-4 border-r border-gray-500 text-left">No.</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-left">Username</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-left">Email</th>
                        <th class="px-6 py-4 border-r border-gray-500 text-left">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-base border-r dark:border-gray-600">{{ $user->role ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
