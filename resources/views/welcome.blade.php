@extends('layouts.app')

@section('content')
<div class="relative min-h-screen flex flex-col justify-center items-center 
    bg-no-repeat bg-contain bg-center 
    text-gray-900 dark:text-white
    bg-white dark:bg-gray-900"
    style="background-image: url('{{ asset('images/logo1.png') }}');">

    <!-- Overlay transparan -->
    <div class="absolute inset-0 bg-white/65 dark:bg-gray-900/60 z-0"></div>

    <!-- Konten utama -->
    <div class="relative z-10 text-center px-4">
        <h1 class="text-4xl font-bold mb-4">Selamat Datang di SPK SMART Diskon</h1>
        <p class="mb-6 max-w-xl mx-auto">
            Sistem ini membantu Anda menentukan peserta terbaik berdasarkan kriteria yang telah ditentukan, menggunakan metode SMART.
        </p>

        <div class="flex gap-4 justify-center">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-white rounded" style="background-color: #372456;">
                    Login
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
