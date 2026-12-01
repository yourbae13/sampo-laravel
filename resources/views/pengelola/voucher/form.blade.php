@extends('layouts.pengelola')

@php $isEdit = $voucher->exists; @endphp

@section('title', $isEdit ? 'Edit Voucher' : 'Tambah Voucher')
@section('page_title', $isEdit ? 'Edit Voucher' : 'Tambah Voucher')
@section('page_subtitle', 'Voucher diskon untuk ' . $wisata->Nama_Wisata)

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6">
        {{-- Info wisata --}}
        <div class="flex items-center gap-3 pb-4 mb-4 border-b">
            <img src="{{ $wisata->gambar_url }}" alt="" class="h-12 w-12 rounded-lg object-cover"
                 onerror="this.onerror=null;this.src='https://via.placeholder.com/48?text=W';">
            <div>
                <p class="font-semibold text-gray-800">{{ $wisata->Nama_Wisata }}</p>
                <p class="text-xs text-gray-500">Tiket dewasa Rp{{ number_format($wisata->Harga_Tiket_Dewasa, 0, ',', '.') }} · anak Rp{{ number_format($wisata->Harga_Tiket_Anak, 0, ',', '.') }}</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 rounded">
                <ul class="text-red-700 text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('pengelola.voucher.update', $voucher->ID_Voucher) : route('pengelola.voucher.store', $wisata->ID_Wisata) }}"
              class="space-y-4">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="Kode_Voucher" class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher <span class="text-red-500">*</span></label>
                    <input type="text" id="Kode_Voucher" name="Kode_Voucher" maxlength="50" required
                           value="{{ old('Kode_Voucher', $voucher->Kode_Voucher) }}" placeholder="Contoh: LIBURAN25"
                           class="w-full px-3 py-2 border rounded-lg uppercase font-mono focus:ring-gray-500 focus:border-gray-500">
                </div>
                <div>
                    <label for="Diskon_Persen" class="block text-sm font-medium text-gray-700 mb-1">Diskon <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="Diskon_Persen" name="Diskon_Persen" min="1" max="100" required
                               value="{{ old('Diskon_Persen', $voucher->Diskon_Persen) }}" placeholder="10"
                               class="w-full pl-3 pr-8 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
                        <span class="absolute right-3 top-2 text-gray-500">%</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="Tanggal_Berlaku" class="block text-sm font-medium text-gray-700 mb-1">Berlaku Mulai <span class="text-red-500">*</span></label>
                    <input type="date" id="Tanggal_Berlaku" name="Tanggal_Berlaku" required
                           value="{{ old('Tanggal_Berlaku', $voucher->Tanggal_Berlaku ?? now()->toDateString()) }}"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
                </div>
                <div>
                    <label for="Tanggal_Kadaluarsa" class="block text-sm font-medium text-gray-700 mb-1">Berlaku Sampai <span class="text-red-500">*</span></label>
                    <input type="date" id="Tanggal_Kadaluarsa" name="Tanggal_Kadaluarsa" required
                           value="{{ old('Tanggal_Kadaluarsa', $voucher->Tanggal_Kadaluarsa) }}"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
                </div>
            </div>

            <p class="text-xs text-gray-500"><i class="fas fa-info-circle mr-1"></i>Wisatawan memasukkan kode ini di halaman pembayaran. Kode otomatis diubah ke huruf besar.</p>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('pengelola.wisata.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2 rounded-lg">Batal</a>
                <button type="submit" class="flex-1 bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 rounded-lg">
                    <i class="fas fa-save mr-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Voucher' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
