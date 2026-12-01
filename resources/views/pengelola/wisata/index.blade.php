@extends('layouts.pengelola')

@section('title', 'Daftar Wisata')
@section('page_title', 'Daftar Wisata yang Terdaftar')
@section('page_subtitle', 'Pantau status persetujuan, kelola wisata, dan lihat tren kunjungan')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('pengelola.wisata.create') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-medium px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-1"></i> Tambah Wisata
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($wisataList as $wisata)
            <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
                {{-- Gambar utuh (object-contain) di atas latar blur dari gambar yang sama, tinggi card tetap --}}
                <div class="relative h-44 bg-gray-100 overflow-hidden">
                    <div class="absolute inset-0 bg-center bg-cover scale-110 blur-md opacity-60"
                         style="background-image: url('{{ $wisata->gambar_url }}')"></div>
                    <img src="{{ $wisata->gambar_url }}" alt="{{ $wisata->Nama_Wisata }}"
                         class="relative w-full h-full object-contain"
                         onerror="this.onerror=null;this.src='https://via.placeholder.com/400x200?text=Wisata';">
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-gray-800">{{ $wisata->Nama_Wisata }}</h3>
                        @include('pengelola.partials.status', ['wisata' => $wisata])
                    </div>
                    @if ($wisata->isRejected() && $wisata->alasan_penolakan)
                        <p class="mt-2 text-xs text-red-700 bg-red-50 rounded p-2">Alasan: {{ $wisata->alasan_penolakan }}</p>
                    @endif

                    <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $wisata->Deskripsi }}</p>

                    <dl class="mt-3 text-sm grid grid-cols-2 gap-y-1">
                        <dt class="text-gray-500">Kategori</dt><dd class="text-gray-800 capitalize">{{ $wisata->Kategori }}</dd>
                        <dt class="text-gray-500">Tiket Dewasa</dt><dd class="text-gray-800">Rp{{ number_format($wisata->Harga_Tiket_Dewasa, 0, ',', '.') }}</dd>
                        <dt class="text-gray-500">Tiket Anak</dt><dd class="text-gray-800">Rp{{ number_format($wisata->Harga_Tiket_Anak, 0, ',', '.') }}</dd>
                        <dt class="text-gray-500">Jam Operasional</dt><dd class="text-gray-800">{{ $wisata->Jam_Operasional }}</dd>
                    </dl>

                    @if ($wisata->vouchers->count())
                        <div class="mt-3 border-t pt-3 text-xs text-gray-600 space-y-1">
                            <p class="font-semibold text-gray-700">Voucher</p>
                            @foreach ($wisata->vouchers as $voucher)
                                @php $expired = $voucher->Tanggal_Kadaluarsa && $voucher->Tanggal_Kadaluarsa < now()->toDateString(); @endphp
                                <div class="flex items-center justify-between gap-2 {{ $expired ? 'opacity-60' : '' }}">
                                    <p>
                                        <span class="font-mono bg-gray-100 px-1 rounded">{{ $voucher->Kode_Voucher }}</span>
                                        {{ $voucher->Diskon_Persen }}% · s/d {{ \Carbon\Carbon::parse($voucher->Tanggal_Kadaluarsa)->format('d/m/Y') }}
                                        @if ($expired)<span class="text-red-600">(kadaluarsa)</span>@endif
                                    </p>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ route('pengelola.voucher.edit', $voucher->ID_Voucher) }}" class="text-blue-600 hover:text-blue-800" title="Edit voucher"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('pengelola.voucher.destroy', $voucher->ID_Voucher) }}" method="POST"
                                              onsubmit="return confirm('Hapus voucher {{ $voucher->Kode_Voucher }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus voucher"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-auto pt-4">
                        <a href="{{ route('pengelola.analisis.index', ['id_wisata' => $wisata->ID_Wisata]) }}"
                           class="block text-center bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 rounded-lg">
                            <i class="fas fa-chart-line mr-1"></i> Lihat Tren Kunjungan
                        </a>
                        <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                            <a href="{{ route('pengelola.wisata.edit', $wisata->ID_Wisata) }}"
                               class="text-center border border-gray-300 rounded-lg py-2 hover:bg-gray-50"><i class="fas fa-edit mr-1"></i>Edit</a>
                            @if ($wisata->Lokasi_Tempat)
                                <a href="{{ $wisata->Lokasi_Tempat }}" target="_blank" rel="noopener"
                                   class="text-center border border-gray-300 rounded-lg py-2 hover:bg-gray-50"><i class="fas fa-map-marker-alt mr-1"></i>Lokasi</a>
                            @else
                                <span></span>
                            @endif
                            <a href="{{ route('pengelola.voucher.create', $wisata->ID_Wisata) }}"
                               class="text-center border border-gray-300 rounded-lg py-2 hover:bg-gray-50"><i class="fas fa-tag mr-1"></i>Tambah Voucher</a>
                            <form action="{{ route('pengelola.wisata.destroy', $wisata->ID_Wisata) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full border border-red-300 text-red-600 rounded-lg py-2 hover:bg-red-50">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-md p-10 text-center text-gray-500">
                <i class="fas fa-map text-4xl mb-3 text-gray-300"></i>
                <p>Belum ada data wisata. <a href="{{ route('pengelola.wisata.create') }}" class="text-blue-600">Tambahkan sekarang</a>.</p>
            </div>
        @endforelse
    </div>
@endsection
