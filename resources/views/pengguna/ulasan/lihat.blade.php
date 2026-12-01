@extends('layouts.pengguna')

@section('title')
Ulasan Wisata
@endsection

@section('header_eyebrow', 'Ulasan Wisata')
@section('header_title', 'Ulasan Pengunjung')

@section('content')
<div class="py-12 px-4">
<div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-8">
    <h1 class="text-2xl md:text-3xl font-bold text-center text-gray-900 mb-6">
        Ulasan:
        <span class="text-yellow-500">{{ $wisata->Nama_Wisata }}</span>
    </h1>
    <a href="{{ route('pengguna.wisata.index') }}"
class="w-full mb-8 inline-flex items-center justify-center gap-2 border-2 border-gray-800 text-gray-800 font-bold uppercase tracking-wide text-sm px-6 py-2.5 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition"><i class="fas fa-arrow-left"></i>
Kembali
</a>
    @if ($ulasan->count() > 0)
        <div class="space-y-6">
            @foreach ($ulasan as $row)
                <div class="bg-gray-50 border border-gray-100 p-6 rounded-2xl">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <div class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                                <span class="h-8 w-8 rounded-full bg-gray-800 text-yellow-400 flex items-center justify-center text-xs font-bold">{{ strtoupper(mb_substr($row->Nama_Pengguna ?? 'P', 0, 1)) }}</span> {{ $row->Nama_Pengguna }}
                            </div>
                            <div class="text-xs text-gray-400 italic">
                                {{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <div class="flex text-yellow-500 text-xl">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $row->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>

                    <p class="text-gray-800 mb-3 whitespace-pre-line">
                        {{ $row->komentar }}
                    </p>

                    @if ($row->foto)
                        <img src="{{ asset('img/' . $row->foto) }}"
                             class="mx-auto rounded-lg shadow max-w-md max-h-80 mb-3 object-contain">
                    @endif

                    @if ($row->video)
                        <video controls
                               src="{{ asset('uploads/' . $row->video) }}"
                               class="w-full max-w-lg mx-auto mb-3 rounded shadow">
                        </video>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500">
            Belum ada ulasan untuk wisata ini.
        </p>
    @endif
</div>
</div>
@endsection
