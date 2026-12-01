@extends('layouts.pengguna')

@section('title')
Wisata Kabupaten Sampang
@endsection
@section('nav_overlay', '1')

@push('head')
<style>
    .eyebrow { display:flex; align-items:center; justify-content:center; gap:.9rem; letter-spacing:.15em; }
    .eyebrow::before, .eyebrow::after { content:''; width:2rem; height:2px; background:currentColor; opacity:.6; }
</style>
@endpush

@php
    $namaDepan = \Illuminate\Support\Str::of($user->Nama_Pengguna ?? 'Wisatawan')->explode(' ')->first();
    $layanan = [
        ['ikon' => 'fa-map-location-dot', 'judul' => 'Rekomendasi Wisata', 'teks' => 'Temukan destinasi yang paling sesuai dengan jenis wisata, rating, harga, dan popularitas pilihanmu.', 'url' => route('pengguna.wisata.index'), 'aksi' => 'Telusuri Wisata', 'badge' => null],
        ['ikon' => 'fa-ticket', 'judul' => 'Riwayat & E-Tiket', 'teks' => 'Pantau pesananmu, buka e-tiket ber-QR, unduh PDF, dan beri ulasan setelah berkunjung.', 'url' => route('pengguna.riwayat'), 'aksi' => 'Lihat Riwayat', 'badge' => $kunjunganAktif > 0 ? $kunjunganAktif . ' kunjungan aktif' : null],
        ['ikon' => 'fa-id-card', 'judul' => 'Profil Saya', 'teks' => 'Lengkapi data diri sekali, lalu data pemesan terisi otomatis setiap kali memesan tiket.', 'url' => route('pengguna.profil'), 'aksi' => 'Buka Profil', 'badge' => $user && !$user->profilLengkap() ? 'Belum lengkap' : null],
    ];
    $alasan = [
        ['fa-circle-info', 'Informasi Lengkap', 'Deskripsi, harga tiket, jam operasional, dan lokasi tersedia dalam satu tempat.'],
        ['fa-wand-magic-sparkles', 'Rekomendasi Personal', 'Destinasi diurutkan sesuai preferensimu dengan metode Content-Based Filtering.'],
        ['fa-tags', 'Harga Transparan', 'Harga dewasa & anak jelas sejak awal — kategori tiket ditentukan otomatis dari umur.'],
        ['fa-qrcode', 'E-Tiket Instan', 'Tanpa antre di loket. Tunjukkan e-tiket ber-QR saat tiba di lokasi wisata.'],
    ];
@endphp

@section('content')
{{-- ================= HERO ================= --}}
<section class="relative min-h-screen flex items-center justify-center text-center text-white bg-gray-900 overflow-hidden">
    @if ($hero)
        <div class="absolute inset-0 bg-center bg-cover scale-105" style="background-image:url('{{ $hero }}')"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-b from-gray-900/70 via-gray-900/55 to-gray-900/85"></div>

    <div class="relative px-6 pt-24 pb-16 max-w-4xl">
        <img src="{{ asset('img/Logo.png') }}" alt="Sampo" class="h-16 mx-auto">
        <p class="mt-4 text-yellow-400 font-semibold tracking-[.2em] uppercase text-sm">Halo, {{ $namaDepan }} — selamat datang di Sampo</p>
        <h1 class="mt-4 text-4xl md:text-6xl font-bold uppercase leading-tight">
            Rasakan Pesona Wisata <span class="text-yellow-400">Sampang</span>
        </h1>
        <p class="mt-5 text-lg text-gray-200">Dari pantai, bukit, hingga wisata religi dan budaya — temukan destinasi terbaik dan pesan tiketnya di sini.</p>
        <a href="{{ route('pengguna.wisata.index') }}"
           class="mt-10 inline-flex items-center gap-4 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide pl-7 pr-2 py-2 rounded-full shadow-xl transition group">
            Telusuri Wisata
            <span class="h-10 w-10 rounded-full bg-white flex items-center justify-center group-hover:translate-x-1 transition"><i class="fas fa-arrow-right"></i></span>
        </a>

        <dl class="mt-14 grid grid-cols-3 gap-6 max-w-md mx-auto">
            <div><dd class="text-3xl font-bold text-yellow-400">{{ $statistik['destinasi'] }}</dd><dt class="text-xs uppercase tracking-wide text-gray-300 mt-1">Destinasi</dt></div>
            <div><dd class="text-3xl font-bold text-yellow-400">{{ $statistik['kategori'] }}</dd><dt class="text-xs uppercase tracking-wide text-gray-300 mt-1">Jenis Wisata</dt></div>
            <div><dd class="text-3xl font-bold text-yellow-400">{{ $statistik['ulasan'] }}</dd><dt class="text-xs uppercase tracking-wide text-gray-300 mt-1">Ulasan</dt></div>
        </dl>
    </div>

    <a href="#layanan" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/70 hover:text-yellow-400 animate-bounce" aria-label="Gulir ke bawah">
        <i class="fas fa-chevron-down text-xl"></i>
    </a>
</section>

{{-- ================= LAYANAN ================= --}}
<section id="layanan" class="py-20 bg-gray-100 scroll-mt-20">
    <div class="container mx-auto px-6">
        <p class="eyebrow text-gray-500 text-sm uppercase">Fitur Unggulan</p>
        <h2 class="mt-3 text-center text-2xl md:text-3xl font-bold uppercase tracking-wide text-yellow-600">Semua Kebutuhan Wisatamu dalam Satu Tempat</h2>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach ($layanan as $l)
                <a href="{{ $l['url'] }}" class="group relative h-96 rounded-3xl overflow-hidden shadow-lg bg-gray-800 text-white flex flex-col justify-end p-7 hover:-translate-y-1 transition duration-300">
                    <div class="absolute -top-16 -right-16 h-56 w-56 rounded-full border-[28px] border-yellow-500/10 group-hover:border-yellow-500/20 transition"></div>
                    <i class="fas {{ $l['ikon'] }} absolute top-10 left-7 text-6xl text-yellow-500 group-hover:scale-110 transition"></i>
                    @if ($l['badge'])
                        <span class="absolute top-6 right-6 bg-yellow-500 text-gray-900 text-xs font-bold px-3 py-1 rounded-full">{{ $l['badge'] }}</span>
                    @endif
                    <h3 class="relative text-2xl font-bold">{{ $l['judul'] }}</h3>
                    <p class="relative mt-2 text-gray-300 text-sm leading-relaxed min-h-[4.5rem]">{{ $l['teks'] }}</p>
                    <span class="relative mt-6 self-start inline-flex items-center gap-2 bg-yellow-500 group-hover:bg-yellow-400 text-gray-900 text-xs font-bold uppercase tracking-wide px-5 py-2.5 rounded-full transition">
                        {{ $l['aksi'] }} <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= BANNER AJAKAN ================= --}}
<section class="relative py-28 text-center text-white bg-gray-800 overflow-hidden">
    @if ($hero)
        <div class="absolute inset-0 bg-center bg-cover bg-fixed opacity-35" style="background-image:url('{{ $hero }}')"></div>
    @endif
    <div class="absolute inset-0 bg-gray-900/50"></div>
    <div class="relative px-6 max-w-3xl mx-auto">
        <h2 class="text-3xl md:text-5xl font-bold uppercase">Jelajahi Sisi Lain Sampang</h2>
        <p class="mt-4 text-gray-200 text-lg">Bukit hijau, pantai tenang, hingga jejak sejarah dan religi — biarkan Sampo merekomendasikan destinasi yang paling cocok untukmu.</p>
        <a href="{{ route('pengguna.wisata.index') }}"
           class="mt-10 inline-flex items-center gap-4 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide pl-7 pr-2 py-2 rounded-full shadow-xl transition group">
            Telusuri Wisata
            <span class="h-10 w-10 rounded-full bg-white flex items-center justify-center group-hover:translate-x-1 transition"><i class="fas fa-compass"></i></span>
        </a>
    </div>
</section>

{{-- ================= KENAPA SAMPO ================= --}}
<section class="py-20 bg-yellow-500">
    <div class="container mx-auto px-6">
        <p class="eyebrow text-gray-800 text-sm uppercase">Kenapa Memilih Sampo?</p>
        <h2 class="mt-3 text-center text-2xl md:text-3xl font-bold uppercase tracking-wide text-gray-900">Teman Terpercaya untuk Berwisata di Sampang</h2>
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 max-w-6xl mx-auto">
            @foreach ($alasan as [$ikon, $judul, $teks])
                <div class="rounded-2xl border border-gray-900/15 bg-white/25 p-6 hover:bg-white/40 transition">
                    <div class="h-14 w-14 rounded-xl bg-gray-900 text-yellow-400 flex items-center justify-center text-2xl"><i class="fas {{ $ikon }}"></i></div>
                    <h3 class="mt-5 text-lg font-bold text-gray-900">{{ $judul }}</h3>
                    <p class="mt-2 text-sm text-gray-800 leading-relaxed">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= ULASAN TERBARU (ulasan website dari "Ulas Kami") ================= --}}
<section class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">
        <p class="eyebrow text-gray-500 text-sm uppercase">Ulasan Terbaru</p>
        <h2 class="mt-3 text-center text-2xl md:text-3xl font-bold uppercase tracking-wide text-yellow-600">Kata Mereka tentang Sampo</h2>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @forelse ($ulasan as $u)
                <figure class="bg-white rounded-3xl shadow-lg p-7 flex flex-col">
                    <i class="fas fa-quote-left text-3xl text-yellow-500/70"></i>
                    <blockquote class="mt-3 text-gray-700 flex-1 leading-relaxed">{{ $u->Ulasan }}</blockquote>
                    <figcaption class="mt-5 pt-4 border-t text-sm flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-gray-800 text-yellow-400 flex items-center justify-center font-bold">
                            {{ strtoupper(mb_substr($u->Nama ?: 'P', 0, 1)) }}
                        </span>
                        <span>
                            <span class="block font-semibold text-gray-900">{{ $u->Nama }}</span>
                            <span class="block text-gray-500">{{ \Carbon\Carbon::parse($u->Dibuat_Pada)->translatedFormat('d M Y') }}</span>
                        </span>
                    </figcaption>
                </figure>
            @empty
                <div class="col-span-full bg-white rounded-3xl shadow p-8 text-center text-gray-500">
                    Belum ada ulasan untuk Sampo.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
