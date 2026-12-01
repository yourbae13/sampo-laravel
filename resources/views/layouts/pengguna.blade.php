<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ trim($__env->yieldContent('title', 'Sampo')) }} - Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #nav.scrolled, #nav.solid { background: rgb(17 24 39 / .97); box-shadow: 0 4px 20px rgb(0 0 0 / .25); }
        .eyebrow { display:flex; align-items:center; justify-content:center; gap:.9rem; letter-spacing:.15em; }
        .eyebrow::before, .eyebrow::after { content:''; width:2rem; height:2px; background:currentColor; opacity:.6; }
        .eyebrow-left { justify-content:flex-start; }
        .eyebrow-left::before { display:none; }
    </style>
    @stack('head')
</head>
@php
    // Navbar transparan di atas foto hanya pada halaman yang meminta (Home); halaman lain gelap.
    $navOverlay = trim($__env->yieldContent('nav_overlay')) === '1';
    $penggunaLogin = Auth::guard('web')->check();
    $menu = [
        ['Home', route('pengguna.home'), 'pengguna.home'],
        ['Riwayat', route('pengguna.riwayat'), 'pengguna.riwayat'],
        ['Profil', route('pengguna.profil'), 'pengguna.profil'],
        ['Tentang Kami', route('about'), 'about'],
        ['Ulas Kami', route('review'), 'review'],
    ];
@endphp
<body class="@yield('body_class', 'bg-gray-100 text-gray-800') min-h-screen flex flex-col">

{{-- ================= NAVBAR ================= --}}
<header id="nav" class="{{ $navOverlay ? 'fixed' : 'sticky solid' }} top-0 inset-x-0 z-50 transition duration-300">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between gap-4">
        <a href="{{ route('pengguna.home') }}" class="flex items-center gap-3 text-white shrink-0">
            <img src="{{ asset('img/Logo.png') }}" class="h-10" alt="Logo">
            <span class="text-2xl font-semibold font-serif">Sampo</span>
        </a>
        <nav class="hidden lg:block">
            <ul class="flex items-center gap-1 rounded-full border border-white/40 bg-white/10 backdrop-blur px-3 py-1.5 text-sm font-semibold uppercase tracking-wide text-white">
                @foreach ($menu as [$label, $url, $rute])
                    <li><a href="{{ $url }}" class="block px-4 py-2 rounded-full {{ request()->routeIs($rute) ? 'text-yellow-400' : 'hover:text-yellow-400' }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="flex items-center gap-2">
            <a href="{{ route('pengguna.wisata.index') }}" class="hidden sm:inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 text-sm font-bold uppercase tracking-wide px-5 py-2.5 rounded-full shadow transition">
                <i class="fas fa-compass"></i> Telusuri Wisata
            </a>
            @if ($penggunaLogin)
                <form action="{{ route('logout') }}" method="POST" class="hidden lg:flex">
                    @csrf
                    <button type="submit" class="h-10 w-10 rounded-full border border-white/40 text-white hover:text-yellow-400 hover:border-yellow-400 transition" title="Logout" aria-label="Logout">
                        <i class="fas fa-right-from-bracket"></i>
                    </button>
                </form>
            @endif
            <button type="button" class="lg:hidden text-white text-2xl px-2" aria-label="Menu"
                    onclick="document.getElementById('menuMobile').classList.toggle('hidden')">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    <ul id="menuMobile" class="hidden lg:hidden bg-gray-900/95 text-white px-6 pb-4 space-y-1">
        @foreach ($menu as [$label, $url, $rute])
            <li><a href="{{ $url }}" class="block py-2 {{ request()->routeIs($rute) ? 'text-yellow-400' : 'hover:text-yellow-400' }}">{{ $label }}</a></li>
        @endforeach
        <li><a href="{{ route('pengguna.wisata.index') }}" class="block py-2 text-yellow-400"><i class="fas fa-compass mr-1"></i>Telusuri Wisata</a></li>
        @if ($penggunaLogin)
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="py-2 hover:text-yellow-400"><i class="fas fa-right-from-bracket mr-1"></i>Logout</button>
                </form>
            </li>
        @endif
    </ul>
</header>

{{-- ================= HEADER HALAMAN (gaya dashboard) ================= --}}
@hasSection('header_title')
    <section class="relative bg-gray-900 text-white overflow-hidden">
        <div class="absolute -top-24 -right-24 h-80 w-80 rounded-full border-[40px] border-yellow-500/10"></div>
        <div class="absolute -bottom-32 -left-20 h-72 w-72 rounded-full border-[36px] border-yellow-500/5"></div>
        <div class="relative container mx-auto px-6 py-14 text-center">
            <p class="eyebrow text-yellow-400 text-xs md:text-sm font-semibold uppercase">@yield('header_eyebrow', 'Sampo')</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-bold uppercase tracking-wide">@yield('header_title')</h1>
            @hasSection('header_subtitle')
                <p class="mt-3 text-gray-300 max-w-2xl mx-auto">@yield('header_subtitle')</p>
            @endif
        </div>
    </section>
@endif

{{-- ================= ISI HALAMAN ================= --}}
<div class="flex-1 bg-gray-100">
    @yield('content')
</div>

{{-- ================= FOOTER ================= --}}
<footer class="bg-gray-900 text-gray-300">
    <div class="container mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <div class="flex items-center gap-3">
                <img class="h-12" src="{{ asset('img/Logo.png') }}" alt="Logo">
                <span class="text-2xl font-semibold font-serif text-white">Sampo</span>
            </div>
            <p class="mt-3 text-sm text-gray-400">Platform informasi, rekomendasi, dan pemesanan tiket wisata Kabupaten Sampang.</p>
        </div>
        <div>
            <h2 class="font-bold text-white mb-2">Alamat</h2>
            <p class="text-sm text-gray-400">Jl. Telekomunikasi No. 1, Bandung Terusan Buahbatu - Bojongsoang, Sukapura, Kec. Dayeuhkolot, Kabupaten Bandung, Jawa Barat 40257</p>
            <h2 class="font-bold text-white mt-4 mb-2">Hubungi Kami</h2>
            <p class="text-sm text-gray-400"><i class="fas fa-phone mr-2"></i>0813-1972-6606</p>
            <p class="text-sm text-gray-400"><i class="fas fa-envelope mr-2"></i>mf123120@gmail.com</p>
        </div>
        <div>
            <h2 class="font-bold text-white mb-2">Laman Terkait</h2>
            <ul class="space-y-1 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-yellow-500">Tentang Kami</a></li>
                <li><a href="{{ route('review') }}" class="hover:text-yellow-500">Ulas Kami</a></li>
                <li><a href="{{ route('pengguna.riwayat') }}" class="hover:text-yellow-500">Riwayat Pemesanan</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-800 text-center text-sm text-gray-500 py-4">&copy; {{ date('Y') }} Sampo — Smart City Sampang</div>
</footer>

@if ($navOverlay)
<script>
    // Navbar transparan di atas foto, menjadi gelap setelah digulir
    (() => {
        const nav = document.getElementById('nav');
        const cek = () => nav.classList.toggle('scrolled', window.scrollY > 40);
        window.addEventListener('scroll', cek, { passive: true });
        cek();
    })();
</script>
@endif
@stack('scripts')
</body>
</html>
