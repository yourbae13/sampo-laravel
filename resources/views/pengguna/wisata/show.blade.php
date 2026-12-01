@extends('layouts.pengguna')

@section('title')
{{ $wisata->Nama_Wisata }}
@endsection

@section('content')
<div class="bg-gray-100">
@php
    $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
    $kategori = \App\Services\RekomendasiWisataService::KATEGORI[strtolower($wisata->Kategori)] ?? ucfirst($wisata->Kategori);
@endphp



<main class="flex-1 container mx-auto px-4 py-8 max-w-6xl">
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('pengguna.wisata.index') }}"
       class="inline-block mb-4 text-gray-700 hover:text-gray-900 font-medium">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Wisata
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        {{-- Gambar --}}
        <div class="relative bg-gray-100 min-h-[18rem] lg:min-h-[28rem] overflow-hidden">
            <div class="absolute inset-0 bg-center bg-cover scale-110 blur-xl opacity-60" style="background-image:url('{{ $wisata->gambar_url }}')"></div>
            <img src="{{ $wisata->gambar_url }}" alt="{{ $wisata->Nama_Wisata }}"
                 class="absolute inset-0 w-full h-full object-contain"
                 onerror="this.onerror=null;this.src='{{ asset('img/w.png') }}'">
        </div>

        {{-- Info --}}
        <div class="p-6 lg:p-8 flex flex-col">
            <span class="self-start text-xs font-semibold uppercase tracking-wide bg-yellow-100 text-yellow-900 px-2.5 py-1 rounded-full">{{ $kategori }}</span>
            <h1 class="text-3xl font-bold text-gray-900 mt-3">{{ $wisata->Nama_Wisata }}</h1>
            <p class="text-sm text-gray-500 mt-1"><i class="fas fa-location-dot mr-1"></i>Kabupaten Sampang</p>

            <div class="flex flex-wrap gap-x-6 gap-y-1 mt-3 text-sm text-gray-700">
                <span>
                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                    @if ($wisata->rating !== null)
                        <b>{{ number_format($wisata->rating, 1, ',', '.') }}</b> ({{ $wisata->jumlah_ulasan }} ulasan)
                    @else
                        Belum ada ulasan
                    @endif
                </span>
                <span><i class="fas fa-users text-gray-400 mr-1"></i>{{ number_format($wisata->kunjungan, 0, ',', '.') }} kunjungan {{ $bulan }}</span>
                <span><i class="fas fa-clock text-gray-400 mr-1"></i>{{ $wisata->Jam_Operasional ?: '-' }}</span>
            </div>

            <div class="mt-5 p-4 bg-gray-50 rounded-xl flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-gray-500">Harga Tiket</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $rp($wisata->Harga_Tiket_Dewasa) }}<span class="text-sm font-normal text-gray-500"> /dewasa</span></p>
                    <p class="text-sm text-gray-600">{{ $rp($wisata->Harga_Tiket_Anak) }} /anak (di bawah {{ \App\Models\Pengguna::UMUR_DEWASA }} tahun)</p>
                </div>
                <a href="{{ route('pengguna.pemesanan.pesan_tiket', ['wisata' => $wisata->Nama_Wisata]) }}"
                   class="bg-gray-800 hover:bg-gray-900 text-yellow-400 font-semibold px-6 py-3 rounded-lg shadow">
                    <i class="fas fa-ticket mr-1"></i> Pesan Tiket
                </a>
            </div>

            <div class="mt-5">
                <h2 class="font-semibold text-gray-900 mb-1">Deskripsi</h2>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $wisata->Deskripsi ?: 'Belum ada deskripsi untuk destinasi ini.' }}</p>
            </div>

            <div class="mt-auto pt-6 grid grid-cols-2 gap-3">
                @if ($wisata->Lokasi_Tempat)
                    <a href="{{ $wisata->Lokasi_Tempat }}" target="_blank" rel="noopener"
                       class="text-center border-2 border-gray-800 text-gray-800 font-semibold py-2 rounded-lg hover:bg-gray-800 hover:text-yellow-400 transition">
                        <i class="fas fa-map-location-dot mr-1"></i> Lihat Maps
                    </a>
                @else
                    <span class="text-center border-2 border-gray-200 text-gray-400 py-2 rounded-lg cursor-not-allowed">
                        <i class="fas fa-map-location-dot mr-1"></i> Maps belum tersedia
                    </span>
                @endif
                <a href="{{ route('pengguna.ulasan.lihat', $wisata->ID_Wisata) }}"
                   class="text-center border-2 border-gray-800 text-gray-800 font-semibold py-2 rounded-lg hover:bg-gray-800 hover:text-yellow-400 transition">
                    <i class="fas fa-comments mr-1"></i> Lihat Ulasan
                </a>
            </div>
        </div>
    </div>
</main>
</div>
@endsection
