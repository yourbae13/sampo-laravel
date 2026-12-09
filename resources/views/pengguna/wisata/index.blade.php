@extends('layouts.pengguna')

@section('title')
Rekomendasi Wisata
@endsection

@section('header_eyebrow', 'Jelajahi Sampang')
@section('header_title', 'Rekomendasi Wisata')
@section('header_subtitle', 'Temukan destinasi di Kabupaten Sampang yang paling sesuai dengan preferensimu.')

@section('content')
<div class="bg-gray-100">
@php
    use App\Services\RekomendasiWisataService as R;
    $select = 'w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500';
    $label = 'block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1';
    $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
    $kriteria = array_filter([
        $pref['kategori'] ? R::KATEGORI[$pref['kategori']] : null,
        $pref['rating'] ? R::RATING[$pref['rating']] : null,
        $pref['harga'] ? R::HARGA[$pref['harga']] : null,
        $pref['popularitas'] ? R::POPULARITAS[$pref['popularitas']] : null,
    ]);
@endphp



<main class="flex-1 container mx-auto px-4 py-8">

    {{-- ================= PREFERENSI ================= --}}
    <form method="GET" action="{{ route('pengguna.wisata.index') }}" class="bg-white rounded-3xl shadow-xl p-6 -mt-14 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 items-end">
            <div class="col-span-2 md:col-span-1 lg:col-span-1">
                <label for="kategori" class="{{ $label }}">Jenis Wisata</label>
                <select id="kategori" name="kategori" class="{{ $select }}">
                    <option value="">Semua Kategori</option>
                    @foreach (R::KATEGORI as $k => $l)
                        <option value="{{ $k }}" @selected($pref['kategori'] === $k)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="rating" class="{{ $label }}"><i class="fas fa-star text-yellow-500"></i> Rating</label>
                <select id="rating" name="rating" class="{{ $select }}">
                    <option value="">-- Pilih --</option>
                    @foreach (R::RATING as $k => $l)
                        <option value="{{ $k }}" @selected($pref['rating'] === $k)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="harga" class="{{ $label }}"><i class="fas fa-tag text-yellow-500"></i> Harga</label>
                <select id="harga" name="harga" class="{{ $select }}">
                    <option value="">-- Pilih --</option>
                    @foreach (R::HARGA as $k => $l)
                        <option value="{{ $k }}" @selected($pref['harga'] === $k)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="popularitas" class="{{ $label }}"><i class="fas fa-chart-simple text-yellow-500"></i> Popularitas</label>
                <select id="popularitas" name="popularitas" class="{{ $select }}">
                    <option value="">-- Pilih --</option>
                    @foreach (R::POPULARITAS as $k => $l)
                        <option value="{{ $k }}" @selected($pref['popularitas'] === $k)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2 md:col-span-1">
                <label for="cari" class="{{ $label }}">Cari</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                    <input id="cari" type="search" name="cari" value="{{ $cari }}" placeholder="Nama wisata..." class="{{ $select }} pl-9">
                </div>
            </div>
            <div class="col-span-2 md:col-span-3 lg:col-span-1">
                <button type="submit" class="w-full whitespace-nowrap bg-gray-800 hover:bg-gray-900 text-yellow-400 font-semibold rounded-lg px-4 py-2">
                    <i class="fas fa-wand-magic-sparkles mr-1"></i> Rekomendasikan
                </button>
            </div>
        </div>
    </form>

    <div class="mt-6">
        @include('pengguna.partials.flash')
    </div>

    @foreach ($peringatan as $p)
        <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-900 rounded text-sm">{{ $p }}</div>
    @endforeach

    {{-- Keterangan dasar rekomendasi --}}
    @unless ($populer)
    <div class="mt-6 mb-4 flex flex-wrap items-center gap-2 text-sm text-gray-700">
        @if ($pakaiDefault)
            <span><i class="fas fa-fire text-orange-500 mr-1"></i>Rekomendasi populer bulan <b>{{ $bulan }}</b>: rating tertinggi &amp; kunjungan terbanyak.</span>
        @else
            <span>Diurutkan dari yang paling sesuai dengan:</span>
            @foreach ($kriteria as $k)
                <span class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-900 font-medium">{{ $k }}</span>
            @endforeach
        @endif
        @if ($cari)
            <span>· kata kunci “<b>{{ $cari }}</b>”</span>
        @endif
        @if (!$pakaiDefault || $cari)
            <a href="{{ route('pengguna.wisata.index') }}" class="text-gray-500 hover:text-gray-800 underline"><i class="fas fa-rotate-left mr-1"></i>Atur ulang</a>
        @endif
        <span class="ml-auto text-gray-500">{{ $wisata->count() }} destinasi</span>
    </div>
    @endunless

    {{-- ================= HASIL ================= --}}
    @if ($populer)
        {{-- Tampilan awal: dua daftar terpisah --}}
        @php $seksi = [
            'rating'    => ['ikon' => 'fa-star text-yellow-500', 'judul' => 'Rating Tertinggi', 'sub' => 'Destinasi dengan penilaian terbaik dari pengunjung'],
            'kunjungan' => ['ikon' => 'fa-fire text-orange-500', 'judul' => 'Kunjungan Terbanyak Bulan Ini', 'sub' => 'Paling ramai dikunjungi pada ' . $bulan],
        ]; @endphp
        @foreach ($seksi as $key => $sec)
            <section class="mt-8">
                <div class="mb-3">
                    <h2 class="text-xl font-bold text-gray-900"><i class="fas {{ $sec['ikon'] }} mr-2"></i>{{ $sec['judul'] }}</h2>
                    <p class="text-sm text-gray-500">{{ $sec['sub'] }}</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @forelse ($populer[$key]->take(8) as $i => $row)
                        @include('pengguna.wisata._card', ['row' => $row, 'i' => $i, 'mode' => $key])
                    @empty
                        <p class="col-span-full text-gray-500 bg-white rounded-2xl shadow p-6 text-center">Belum ada destinasi yang tersedia.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse ($wisata as $i => $row)
                @include('pengguna.wisata._card', ['row' => $row, 'i' => $i, 'mode' => 'skor'])
            @empty
                <div class="col-span-full bg-white rounded-2xl shadow p-10 text-center">
                    <i class="fas fa-magnifying-glass text-4xl text-gray-300 mb-3"></i>
                    <h3 class="font-bold text-gray-800">Destinasi tidak ditemukan</h3>
                    <p class="text-gray-500 text-sm mt-1">Coba ubah kata kunci atau preferensi kamu.</p>
                    <a href="{{ route('pengguna.wisata.index') }}" class="inline-block mt-4 text-yellow-700 underline">Lihat semua rekomendasi</a>
                </div>
            @endforelse
        </div>
    @endif

    <p class="mt-6 text-xs text-gray-500">
        <i class="fas fa-circle-info mr-1"></i>Skor kecocokan dihitung dengan metode <i>Content-Based Filtering</i>: karakteristik tiap destinasi
        (jenis wisata, rating, harga, jumlah kunjungan bulan ini) dibandingkan dengan preferensi yang kamu pilih.
    </p>
</main>
</div>
@endsection
