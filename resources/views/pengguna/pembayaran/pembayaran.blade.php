@extends('layouts.pengguna')

@section('title')
Checkout Pemesanan
@endsection

@push('head')
<script src="https://unpkg.com/lucide@latest"></script>
@endpush

@section('header_eyebrow', 'Pembayaran')
@section('header_title', 'Checkout')
@section('header_subtitle', 'Periksa rincian, gunakan voucher, lalu pilih metode pembayaran')

@section('content')
<div class="py-12 px-4">
  <div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-xl">
    <h1 class="text-3xl font-bold text-center mb-8 flex items-center justify-center gap-2 text-gray-900">
      <i data-lucide="shopping-bag" class="w-7 h-7 text-yellow-500"></i> Konfirmasi Pemesanan
    </h1>

    <!-- Info Wisata -->
    <div class="rounded-2xl overflow-hidden mb-6 shadow-lg">
      @php
          $gambarPath = $gambar != 'default.jpg' ? asset('storage/wisata/' . $gambar) : asset('img/default.jpg');
      @endphp
      <img src="{{ $gambarPath }}" 
           alt="{{ $wisata }}" 
           class="w-full h-56 object-cover"
      />
      <div class="bg-gray-800 px-5 py-3 text-white font-semibold text-lg flex items-center gap-2">
        <i data-lucide="map-pin" class="w-4 h-4 text-yellow-400"></i> {{ $wisata }}
      </div>
    </div>

    <!-- Form Pilihan Voucher dan Metode Pembayaran -->
    <form method="post" class="bg-gray-50 border border-gray-100 rounded-2xl p-6 mb-6">
      @csrf
      
      @if (!empty($error_voucher))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 mb-4 rounded-xl">{{ $error_voucher }}</div>
      @endif

      <div class="mb-4">
        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5 flex items-center gap-1">
          <i data-lucide="percent" class="w-4 h-4 text-gray-500"></i> Masukkan Kode Voucher
        </label>
        <input type="text" name="voucher" value="{{ $voucher_terpilih }}"
               class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-yellow-500"
               placeholder="Masukkan kode voucher" />
      </div>

      <div>
        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5 flex items-center gap-1">
          <i data-lucide="credit-card" class="w-4 h-4 text-gray-500"></i> Metode Pembayaran
        </label>
        <select name="metode" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-yellow-500">
          @php
            $opsi = ['GoPay', 'OVO', 'DANA', 'Transfer Mandiri', 'Transfer BRI', 'Transfer BNI', 'Transfer BCA'];
          @endphp
          @foreach($opsi as $opsi_pilihan)
            <option value="{{ $opsi_pilihan }}" {{ $metode_pembayaran === $opsi_pilihan ? 'selected' : '' }}>
              {{ $opsi_pilihan }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mt-6 text-right">
        <button type="submit" class="ml-auto inline-flex items-center gap-2 border-2 border-gray-800 text-gray-800 font-bold uppercase tracking-wide text-xs px-5 py-2 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition">
          <i data-lucide="refresh-cw" class="w-4 h-4"></i> Perbarui
        </button>
      </div>
    </form>

    <!-- Rincian Pembayaran -->
    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 mb-6">
      <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
        <i data-lucide="receipt" class="w-5 h-5 text-yellow-500"></i> Rincian Pembayaran
      </h2>
      <div class="space-y-2 text-sm text-gray-700">
        @if (session('tanggal_kunjungan'))
        <div class="flex justify-between">
          <span>Tanggal Kunjungan</span>
          <span class="font-medium">{{ \Carbon\Carbon::parse(session('tanggal_kunjungan'))->locale('id')->translatedFormat('l, d F Y') }}</span>
        </div>
        @endif
        <div class="flex justify-between">
          <span>Total Tiket ({{ $jumlah }})</span>
          <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
          <span>Biaya Layanan</span>
          <span>Rp {{ number_format($biaya_layanan, 0, ',', '.') }}</span>
        </div>
        @if ($diskon > 0)
        <div class="flex justify-between text-green-600 font-medium">
          <span>Diskon Voucher ({{ $voucher_terpilih }})</span>
          <span>- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
        </div>
        @endif
        <hr class="my-2">
        <div class="flex justify-between text-lg font-bold text-gray-900">
          <span>Total Bayar</span>
          <span>Rp {{ number_format($total_setelah_diskon, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>

    <!-- Tombol Buat Pesanan -->
    <div class="flex justify-between items-center mt-6">
      <div class="bg-gray-800 text-yellow-400 font-bold px-5 py-2.5 rounded-full flex items-center gap-2">
        <i data-lucide="wallet" class="w-4 h-4"></i> Rp {{ number_format($total_setelah_diskon, 0, ',', '.') }}
      </div>
      <form action="{{ route('pengguna.pembayaran.proses') }}" method="post">
        @csrf
        <input type="hidden" name="total_bayar" value="{{ $total_setelah_diskon }}">
        <input type="hidden" name="voucher" value="{{ $voucher_terpilih }}">
        <input type="hidden" name="metode" value="{{ $metode_pembayaran }}">
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
          <i data-lucide="send" class="w-4 h-4"></i> Buat Pesanan
        </button>
      </form>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>
</div>
@endsection
