{{-- Kartu wisata. Butuh: $row, $i (urutan), $mode = 'skor' | 'rating' | 'kunjungan' --}}
@php
    $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
    $kategoriLabel = \App\Services\RekomendasiWisataService::KATEGORI[strtolower($row->Kategori)] ?? ucfirst($row->Kategori);
@endphp
<article class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
    <div class="relative h-40 bg-gray-100 overflow-hidden">
        <div class="absolute inset-0 bg-center bg-cover scale-110 blur-md opacity-60" style="background-image:url('{{ $row->gambar_url }}')"></div>
        <img src="{{ $row->gambar_url }}" alt="{{ $row->Nama_Wisata }}" class="relative w-full h-full object-contain"
             onerror="this.onerror=null;this.src='{{ asset('img/w.png') }}'">

        @if ($mode === 'skor')
            @php
                $persen = (int) round($row->skor * 100);
                $warna = $persen >= 75 ? 'bg-green-600' : ($persen >= 50 ? 'bg-yellow-500' : 'bg-gray-500');
            @endphp
            @if ($i === 0)
                <span class="absolute top-2 left-2 bg-gray-900/85 text-yellow-400 text-xs font-semibold px-2 py-1 rounded-full"><i class="fas fa-crown mr-1"></i>Teratas</span>
            @endif
            <span class="absolute top-2 right-2 {{ $warna }} text-white text-xs font-bold px-2 py-1 rounded-full" title="Skor kecocokan dengan preferensi">{{ $persen }}% cocok</span>
        @else
            <span class="absolute top-2 left-2 bg-gray-900/85 text-yellow-400 text-xs font-bold px-2.5 py-1 rounded-full">#{{ $i + 1 }}</span>
        @endif
    </div>

    <div class="p-4 flex-1 flex flex-col">
        <h2 class="font-bold text-gray-900 leading-snug">{{ $row->Nama_Wisata }}</h2>
        <p class="text-xs text-gray-500 mt-0.5"><i class="fas fa-location-dot mr-1"></i>Kab. Sampang · {{ $kategoriLabel }}</p>

        <div class="mt-3 space-y-1 text-sm text-gray-700">
            <p class="{{ $mode === 'rating' ? 'font-semibold' : '' }}">
                <i class="fas fa-star text-yellow-500 w-4"></i>
                @if ($row->rating !== null)
                    <b>{{ number_format($row->rating, 1, ',', '.') }}</b> <span class="text-gray-500">({{ $row->jumlah_ulasan }} ulasan)</span>
                @else
                    <span class="text-gray-500">Belum ada ulasan</span>
                @endif
            </p>
            <p class="{{ $mode === 'kunjungan' ? 'font-semibold' : '' }}">
                <i class="fas fa-users text-gray-400 w-4"></i> {{ number_format($row->kunjungan, 0, ',', '.') }} <span class="text-gray-500 font-normal">kunjungan bulan ini</span>
            </p>
            <p>
                <i class="fas fa-ticket text-gray-400 w-4"></i>
                <b>{{ $rp($row->Harga_Tiket_Dewasa) }}</b> <span class="text-gray-500">dewasa</span>
                <span class="text-gray-300 mx-0.5">·</span>
                <b>{{ $rp($row->Harga_Tiket_Anak) }}</b> <span class="text-gray-500">anak</span>
            </p>
        </div>

        @if ($mode === 'skor')
            @foreach ($row->alasan as $a)
                <p class="mt-2 text-xs {{ $a['ok'] ? 'text-green-700' : 'text-gray-400' }}">
                    <i class="fas {{ $a['ok'] ? 'fa-check' : 'fa-xmark' }} mr-1"></i>{{ $a['teks'] }}
                </p>
            @endforeach
        @endif

        <div class="mt-auto pt-4 grid grid-cols-2 gap-2 text-sm">
            <a href="{{ route('pengguna.wisata.show', $row->ID_Wisata) }}"
               class="text-center border-2 border-gray-800 text-gray-800 font-semibold py-1.5 rounded-lg hover:bg-gray-800 hover:text-yellow-400 transition">
                Detail Wisata
            </a>
            <a href="{{ route('pengguna.pemesanan.pesan_tiket', ['wisata' => $row->Nama_Wisata]) }}"
               class="text-center bg-gray-800 hover:bg-gray-900 text-yellow-400 font-semibold py-1.5 rounded-lg border-2 border-gray-800">
                Pesan Tiket
            </a>
        </div>
    </div>
</article>
