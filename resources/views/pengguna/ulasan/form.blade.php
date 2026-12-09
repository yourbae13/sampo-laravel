@extends('layouts.pengguna')

@section('title')
Ulasan Wisata
@endsection

@push('head')
<style>
    .rating {
      direction: rtl;
      unicode-bidi: bidi-override;
      font-size: 2.5rem;
      display: flex;
      justify-content: center;
      gap: 0.25rem;
    }
    .rating input { display: none; }
    .rating label {
      color: #d1d5db;
      cursor: pointer;
      transition: color 0.3s ease;
    }
    .rating label:hover,
    .rating label:hover ~ label { color: #facc15; }
    .rating input:checked ~ label { color: #f59e0b; }
  </style>
@endpush

@section('header_eyebrow', 'Ulasan Wisata')
@section('header_title', 'Beri Ulasan')
@section('header_subtitle', 'Bagikan pengalaman berkunjungmu untuk membantu wisatawan lain')

@section('content')
<div class="py-12 px-4">
<div class="w-full max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-8">

<h1 class="text-2xl md:text-3xl font-bold mb-8 text-center text-gray-900">
  Beri Ulasan untuk:
  <span class="text-yellow-600">{{ $wisata->Nama_Wisata }}</span>
</h1>

@include('pengguna.partials.flash')

<form method="POST" enctype="multipart/form-data" class="space-y-5">
@csrf

<div>
<div class="rating bg-gray-50 border border-gray-100 rounded-2xl py-3">
@for ($i = 5; $i >= 1; $i--)
  <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" @checked((string) old('rating') === (string) $i)>
  <label for="star{{ $i }}">★</label>
@endfor
</div>
@include('pengguna.partials.field-error', ['field' => 'rating'])
</div>

<div>
<label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Foto (opsional)</label>
<input type="file" name="foto" accept="image/jpeg,image/png,image/gif" class="block w-full text-sm bg-gray-50 border border-gray-200 rounded-xl file:mr-3 file:py-2 file:px-4 file:border-0 file:bg-gray-800 file:text-yellow-400 file:font-semibold">
@include('pengguna.partials.field-error', ['field' => 'foto'])
</div>
<div>
<label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Video (opsional)</label>
<input type="file" name="video" class="block w-full text-sm bg-gray-50 border border-gray-200 rounded-xl file:mr-3 file:py-2 file:px-4 file:border-0 file:bg-gray-800 file:text-yellow-400 file:font-semibold">
@include('pengguna.partials.field-error', ['field' => 'video'])
</div>

<div>
<textarea name="komentar" rows="4"
class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl resize-none focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white"
placeholder="Tulis komentar Anda...">{{ old('komentar') }}</textarea>
@include('pengguna.partials.field-error', ['field' => 'komentar'])
</div>

<button class="w-full inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
Kirim Ulasan
</button>
</form>

<a href="{{ route('pengguna.home') }}"
class="w-full mt-3 inline-flex items-center justify-center gap-2 border-2 border-gray-800 text-gray-800 font-bold uppercase tracking-wide text-sm px-6 py-2.5 rounded-full hover:bg-gray-800 hover:text-yellow-400 transition">
Kembali
</a>

<hr class="my-8">

<p class="eyebrow text-gray-500 text-xs font-semibold uppercase mb-6">Daftar Ulasan</p>

@foreach ($ulasan as $row)
<div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-5">
  <div class="flex justify-between">
    <span class="text-sm font-semibold text-gray-900">{{ $row->Nama_Pengguna ?? 'Anonim' }}</span>
    <span class="text-sm text-gray-600">{{ date('d M Y', strtotime($row->tanggal)) }}</span>
  </div>

  <div class="flex text-yellow-500 text-xl mt-2">
    @for ($i = 1; $i <= 5; $i++)
      {{ $i <= $row->rating ? '★' : '☆' }}
    @endfor
  </div>

  <p class="mt-3">{{ $row->komentar }}</p>

  @if ($row->foto)
    <img src="{{ asset('img/'.$row->foto) }}" class="rounded-xl mt-3 max-w-md mx-auto">
  @endif

  @if ($row->video)
    <video src="{{ asset('uploads/'.$row->video) }}" controls class="rounded-xl mt-3 w-full"></video>
  @endif
</div>
@endforeach

</div>
</div>
@endsection
