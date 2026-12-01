@extends('layouts.pengguna')

@section('title')
Pesanan Sukses
@endsection

@push('head')
<script src="https://unpkg.com/lucide@latest"></script>
@endpush

@section('header_eyebrow', 'Pembayaran')
@section('header_title', 'Pesanan Berhasil')

@section('content')
<div class="py-12 px-4 flex items-center justify-center">
  <div class="bg-white shadow-xl rounded-3xl p-10 max-w-lg w-full text-center animate-fade-in">
    <div class="flex justify-center mb-4">
      <div class="bg-green-100 p-5 rounded-full ring-8 ring-green-50">
        <i data-lucide="check-circle" class="text-green-600 w-12 h-12 animate-bounce"></i>
      </div>
    </div>
    <h1 class="text-3xl font-bold text-black mb-2">Pesanan Berhasil!</h1>
    <p class="text-gray-600 mb-6">Terima kasih, pesanan Anda telah kami terima dan sedang diproses.</p>
    
    @if(isset($transaksi_id))
    <div class="bg-gray-50 border border-gray-100 p-4 rounded-2xl mb-6">
      <p class="text-sm text-gray-600">Nomor Transaksi</p>
      <p class="font-bold text-lg text-gray-800">TRX-{{ str_pad($transaksi_id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>
    @endif
    
    <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-3">
      @if (session('kode_booking'))
      <a href="{{ route('pengguna.etiket', session('kode_booking')) }}" class="inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
        <i data-lucide="ticket" class="w-4 h-4"></i>
        Lihat E-Tiket
      </a>
      @endif
      <a href="{{ route('pengguna.home') }}" class="inline-flex items-center justify-center gap-2 border-2 border-gray-800 text-gray-800 font-bold uppercase tracking-wide text-sm px-6 py-2.5 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Beranda
      </a>
      <a href="{{ route('pengguna.riwayat') }}" class="inline-flex items-center justify-center gap-2 border-2 border-gray-800 text-gray-800 font-bold uppercase tracking-wide text-sm px-6 py-2.5 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition">
        <i data-lucide="history" class="w-4 h-4"></i>
        Lihat Riwayat
      </a>
    </div>
    
    <!-- Info tambahan -->
    <div class="mt-8 text-sm text-gray-500">
      <p>• E-tiket dapat dilihat dan diunduh (PDF) di halaman Riwayat Pemesanan</p>
      <p>• Simpan nomor transaksi untuk keperluan verifikasi</p>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>

  <style>
    @keyframes fade-in {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    .animate-fade-in {
      animation: fade-in 0.6s ease-out;
    }
  </style>
</div>
@endsection
