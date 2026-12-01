<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sampo Pengelola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { transition: transform 0.3s; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); z-index: 50; }
            .sidebar.active { transform: translateX(0); }
        }
    </style>
    @stack('head')
</head>
<body class="bg-gray-100">
@php
    $pengelolaUser = Auth::guard('pengelola')->user();
    $menu = function ($route, $icon, $label) {
        $active = request()->routeIs($route);
        $cls = $active ? 'bg-gray-700 text-white' : 'hover:bg-gray-700';
        return '<a href="' . route($route) . '" class="flex items-center p-3 rounded-lg transition ' . $cls . '">'
             . '<i class="fas ' . $icon . ' mr-3 w-5 text-center"></i>' . e($label) . '</a>';
    };
@endphp
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-64 bg-gray-800 text-gray-300 fixed h-full overflow-y-auto">
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/Logo.png') }}" class="h-10" alt="Logo">
                <h1 class="text-xl font-bold">Sampo Pengelola</h1>
            </div>
        </div>

        <nav class="p-4">
            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Dashboard</h2>
            <ul class="space-y-2">
                <li>{!! $menu('pengelola.dashboard', 'fa-home', 'Dashboard') !!}</li>
            </ul>

            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">Manajemen Wisata</h2>
            <ul class="space-y-2">
                <li>{!! $menu('pengelola.wisata.index', 'fa-map-marked-alt', 'Daftar Wisata') !!}</li>
                <li>{!! $menu('pengelola.wisata.create', 'fa-plus-circle', 'Tambah Wisata') !!}</li>
            </ul>

            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">Analisis</h2>
            <ul class="space-y-2">
                <li>{!! $menu('pengelola.analisis.index', 'fa-chart-line', 'Tren Kunjungan') !!}</li>
            </ul>

            <div class="mt-8 pt-6 border-t border-gray-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-red-900 hover:text-white transition text-red-400">
                        <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main -->
    <div class="md:ml-64 flex-1 min-w-0">
        <header class="bg-white shadow-sm border-b sticky top-0 z-40">
            <div class="px-6 py-4 flex justify-between items-center gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="md:hidden text-gray-700 text-xl"
                            onclick="document.getElementById('sidebar').classList.toggle('active')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-2xl font-bold text-gray-800 truncate">@yield('page_title', 'Dashboard')</h2>
                        <p class="text-gray-600 text-sm truncate">@yield('page_subtitle', 'Selamat datang kembali, ' . ($pengelolaUser->Nama_Pengelola ?? 'Pengelola') . '!')</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 shrink-0">
                    <span class="hidden sm:block text-sm text-gray-700 font-medium">{{ $pengelolaUser->Nama_Pengelola ?? '' }}</span>
                    <div class="h-10 w-10 bg-gray-800 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
