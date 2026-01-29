<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="user-role" content="{{ Auth::user()->role }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peminjaman Barang</title>
    @vite(['resources/css/app.css', 'resources/css/admin/admin.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}" type="image/png">
</head>

<body class="font-inter bg-white h-screen overflow-hidden">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @if(Auth::user()->role === 'admin')
            @include('components.sidebar.admin.sidebar')
        @elseif(Auth::user()->role === 'user')
            @include('components.sidebar.officer.sidebar')
        @else
            @include('components.sidebar.borrower.sidebar')
        @endif

        <!-- Main-->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-30 flex-shrink-0">
                @yield('header')
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-8 bg-white">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>