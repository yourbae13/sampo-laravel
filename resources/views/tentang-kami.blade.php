@extends('layouts.pengguna')

@section('title')
Tentang Kami
@endsection

@section('header_eyebrow', 'Tentang Kami')
@section('header_title', 'Hai Pengguna Sampo')

@section('content')
<div class="px-4 py-12">
    <div class="max-w-6xl mx-auto">
        {{-- Foto tim (ditampilkan bila file tersedia di public/img) --}}
        @if (file_exists(public_path('img/Poto Kami.jpeg')))
            <div class="w-full h-[420px] overflow-hidden rounded-3xl shadow-xl mb-10">
                <img src="{{ asset('img/Poto Kami.jpeg') }}" class="w-full h-full object-cover object-center" alt="Tentang Kami">
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-10">
            <p class="eyebrow eyebrow-left text-yellow-600 text-xs font-semibold uppercase">Siapa Kami</p>
            <p class="mt-4 text-lg md:text-xl text-gray-700 leading-relaxed">
                Hadir sejak 2024, kami berkomitmen menciptakan sistem pelayanan publik
                yang berkelanjutan. Sebagai bagian dari Sampang Smart City, Sampo
                bertujuan membuat segala urusan menjadi lebih mudah dan efektif.
            </p>
        </div>

        <p class="eyebrow text-gray-500 text-sm uppercase mt-14">Komitmen Kami</p>
        <h2 class="mt-3 text-center text-2xl md:text-3xl font-bold uppercase tracking-wide text-yellow-600">Tujuan Utama Kami</h2>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php $tujuan = [
                ['fa-diagram-project', 'Integrasi', 'Menghubungkan berbagai sistem dan layanan publik dalam satu platform.'],
                ['fa-lightbulb', 'Inovasi', 'Menghadirkan perubahan sesuai perkembangan dan kebutuhan pengguna.'],
                ['fa-people-group', 'Berorientasi Masyarakat', 'Mengutamakan kebutuhan masyarakat dalam pelayanan publik.'],
            ]; @endphp
            @foreach ($tujuan as [$ikon, $judul, $teks])
                <div class="group relative bg-gray-800 text-white rounded-3xl shadow-lg p-7 overflow-hidden hover:-translate-y-1 transition">
                    <div class="absolute -top-12 -right-12 h-40 w-40 rounded-full border-[22px] border-yellow-500/10 group-hover:border-yellow-500/20 transition"></div>
                    <div class="relative h-14 w-14 rounded-2xl bg-yellow-500 text-gray-900 flex items-center justify-center text-2xl"><i class="fas {{ $ikon }}"></i></div>
                    <h3 class="relative mt-5 text-xl font-bold">{{ $judul }}</h3>
                    <p class="relative mt-2 text-gray-300">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
