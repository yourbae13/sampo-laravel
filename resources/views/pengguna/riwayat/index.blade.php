@extends('layouts.pengguna')

@section('title')
Riwayat Pemesanan
@endsection

@section('header_eyebrow', 'Pesanan Saya')
@section('header_title', 'Riwayat Pemesanan')
@section('header_subtitle', 'Daftar pemesanan yang pernah Anda lakukan')

@push('head')
<style>
    /* Tabel riwayat tidak menyusut di layar kecil (bisa digeser) */
    table { min-width: 900px; }
</style>
@endpush

@section('content')
<main class="container mx-auto px-4 sm:px-6 py-12">
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl shadow-sm"><i class="fas fa-circle-exclamation mr-2"></i>{{ session('error') }}</div>
    @endif
    @if(isset($message))
        <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-xl shadow-sm">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr class="text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 text-left font-semibold">No</th>
                        <th class="px-6 py-4 text-left font-semibold">Nama Tempat</th>
                        <th class="px-6 py-4 text-left font-semibold">Tanggal Pesan</th>
                        <th class="px-6 py-4 text-left font-semibold">Tanggal Kunjungan</th>
                        <th class="px-6 py-4 text-left font-semibold">Total</th>
                        <th class="px-6 py-4 text-left font-semibold">Status</th>
                        <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                        <th class="px-6 py-4 text-left font-semibold text-yellow-400">Ulasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if($riwayat && $riwayat->count() > 0)
                        @php $no = 1; @endphp
                        @foreach($riwayat as $row)
                            <tr class="hover:bg-yellow-50/60 transition">
                                <td class="px-6 py-4 text-gray-500">{{ $no++ }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $row->Nama_Wisata ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ date('d/m/Y', strtotime($row->Tanggal)) }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ date('d/m/Y', strtotime($row->Tanggal_Kunjungan)) }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    Rp {{ number_format($row->Total_Pembayaran ?? $row->Total_Harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $status = $row->Status ?? 'pending';
                                        $colors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'Sukses' => 'bg-green-100 text-green-800',
                                            'failed' => 'bg-red-100 text-red-800',
                                        ];
                                        $color = $colors[$status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide {{ $color }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                {{-- Aksi --}}
                                <td class="px-6 py-4">
                                    @if ($row->Status === 'Sukses' && !empty($row->Kode_Booking))
                                        <a href="{{ route('pengguna.etiket', $row->Kode_Booking) }}"
                                           class="inline-flex items-center gap-1.5 border-2 border-gray-800 text-gray-800 text-sm font-semibold px-4 py-1.5 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition whitespace-nowrap">
                                            <i class="fas fa-ticket-alt"></i>Lihat E-Tiket
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                {{-- Ulasan --}}
                                <td class="px-6 py-4">
                                    @if ($row->bisa_ulas)
                                        <a href="{{ route('pengguna.ulasan.create', $row->ID_Wisata) }}"
                                           class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-400 text-gray-900 text-sm font-bold px-4 py-1.5 rounded-full shadow-sm transition whitespace-nowrap">
                                            <i class="fas fa-star"></i>Isi Ulasan
                                        </a>
                                    @elseif ($row->Status === 'Sukses' && !empty($row->ID_Wisata))
                                        <span class="text-xs text-gray-500 whitespace-nowrap" title="Ulasan bisa diisi H+1 setelah tanggal kunjungan">
                                            <i class="fas fa-clock mr-1"></i>Ulasan mulai {{ $row->ulasan_dibuka->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center text-gray-500">
                                <i class="fas fa-calendar-times text-5xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-bold text-gray-900">Belum ada riwayat pemesanan</h3>
                                <p class="mt-1">Anda belum melakukan pemesanan apapun.</p>
                                <a href="{{ route('pengguna.wisata.index') }}"
                                   class="inline-flex items-center gap-2 mt-6 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-6 py-2.5 rounded-full shadow transition">
                                    Buat Pesanan <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection
