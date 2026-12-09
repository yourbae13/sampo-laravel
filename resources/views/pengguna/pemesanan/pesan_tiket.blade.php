@extends('layouts.pengguna')

@section('title')
Pilih Tiket Wisata
@endsection

@section('header_eyebrow', 'Pesan Tiket')
@section('header_title', 'Pilih Tiket Wisata')
@section('header_subtitle', 'Tentukan tanggal kunjungan dan jumlah tiket')

@section('content')
<div class="px-4 py-12">
    <div class="w-full max-w-xl mx-auto bg-white shadow-xl rounded-3xl p-8">
        <div class="flex items-center justify-center mb-6">
            <div class="h-16 w-16 rounded-2xl bg-gray-800 text-yellow-400 flex items-center justify-center text-3xl shadow"><i class="fas fa-camera"></i></div>
        </div>

        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Pesan Tiket 
            @if($wisata) 
                untuk <span class='text-yellow-600'>{{ $wisata }}</span>
            @else 
                Wisata
            @endif
        </h1>

        @include('pengguna.partials.flash')

        @if($message)
            <p class="text-red-500 text-center font-medium mb-4">{{ $message }}</p>
        @elseif($harga_dewasa > 0 || $harga_anak > 0)
            <form method="POST" action="{{ route('pengguna.pemesanan.proses_pesan_tiket') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="wisata" value="{{ $wisata }}">
                
                <div class="space-y-3">
                    <h2 class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Harga Tiket:</h2>
                    <div class="flex justify-between items-center bg-gray-50 border border-gray-100 p-4 rounded-2xl">
                        <span class="font-medium"><i class="fas fa-user text-yellow-500 mr-2"></i>Dewasa:</span>
                        <span class="font-bold">Rp {{ number_format($harga_dewasa, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-gray-50 border border-gray-100 p-4 rounded-2xl">
                        <span class="font-medium"><i class="fas fa-child text-yellow-500 mr-2"></i>Anak-anak:</span>
                        <span class="font-bold">Rp {{ number_format($harga_anak, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-gray-500">Kategori otomatis dari umur penumpang: {{ \App\Models\Pengguna::UMUR_DEWASA }} tahun ke atas = Dewasa, di bawah {{ \App\Models\Pengguna::UMUR_DEWASA }} tahun = Anak-anak.</p>
                </div>

                @php [$minKunjungan, $maxKunjungan] = \App\Models\Pemesanan::batasKunjungan(); @endphp
                <div>
                    <label for="tanggal_kunjungan" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Tanggal Kunjungan</label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" required
                           min="{{ $minKunjungan->toDateString() }}" max="{{ $maxKunjungan->toDateString() }}"
                           value="{{ old('tanggal_kunjungan', session('wisata') === $wisata ? session('tanggal_kunjungan') : '') }}"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white">
                    <p class="text-xs text-gray-500 mt-1">Bisa dipilih mulai hari ini sampai {{ \App\Models\Pemesanan::MAKS_HARI_KE_DEPAN }} hari ke depan.</p>
                    @include('pengguna.partials.field-error', ['field' => 'tanggal_kunjungan'])
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Jumlah Tiket</label>
                    <div class="flex items-center space-x-3">
                        <button type="button" onclick="updateQty(-1)" class="bg-gray-800 hover:bg-gray-900 text-yellow-400 font-bold rounded-full w-10 h-10 text-xl leading-none">−</button>
                        <input type="text" name="jumlah" id="jumlah" value="{{ max(1, min(20, (int) old('jumlah', 1))) }}" readonly class="text-center w-16 bg-gray-50 border border-gray-200 rounded-xl py-2 font-bold">
                        <button type="button" onclick="updateQty(1)" class="bg-gray-800 hover:bg-gray-900 text-yellow-400 font-bold rounded-full w-10 h-10 text-xl leading-none">+</button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Minimal 1, maksimal 20 tiket per pemesanan.</p>
                    @include('pengguna.partials.field-error', ['field' => 'jumlah'])
                </div>

                <div class="pt-4 text-center">
                    <button name="lanjut" class="inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
                        Lanjut Isi Data <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        @endif
    </div>

    <script>
        const JUMLAH_MIN = 1;
        const JUMLAH_MAX = 20;

        function updateQty(delta) {
            const input = document.getElementById('jumlah');
            const val = parseInt(input.value, 10) || JUMLAH_MIN;
            input.value = Math.min(JUMLAH_MAX, Math.max(JUMLAH_MIN, val + delta));
        }
    </script>
</div>
@endsection
