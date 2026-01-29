<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('Login') }} - {{ config('app.name', 'Aplikasi Peminjaman Alat') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .login-bg {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .card-shadow {
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            }
            .input-focus:focus {
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center login-bg">
            <!-- Logo & App Name -->
            <div class="text-center mb-8">
                <a href="/">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-lg mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                </a>
                <h1 class="text-3xl font-bold text-white mb-2">Sistem Peminjaman Alat</h1>
                <p class="text-white/90 text-sm">UKK Rekayasa Perangkat Lunak 2025/2026</p>
            </div>

            <!-- Login Card -->
            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white card-shadow rounded-2xl mx-4">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-white/80 text-sm">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'Aplikasi Peminjaman Alat') }}</p>
                <p class="mt-1">Dibangun dengan Laravel & Tailwind CSS</p>
            </div>
        </div>
    </body>
</html>