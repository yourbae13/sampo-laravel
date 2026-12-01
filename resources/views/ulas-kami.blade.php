@extends('layouts.pengguna')

@section('title')
Ulasan
@endsection

@section('header_eyebrow', 'Ulas Kami')
@section('header_title', 'Ulasan untuk Sampo')
@section('header_subtitle', 'Masukanmu membantu kami membuat layanan wisata Sampang lebih baik')

@section('content')
<section class="px-4 py-12">
    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-3xl overflow-hidden">
        <div class="relative bg-gray-800 px-8 py-6 overflow-hidden">
            <div class="absolute -top-12 -right-12 h-40 w-40 rounded-full border-[22px] border-yellow-500/10"></div>
            <h1 class="relative text-xl md:text-2xl font-bold text-white">
                Bagaimana Pengalaman Anda Menggunakan Layanan <span class="text-yellow-400">SAMPO</span>?
            </h1>
        </div>

        <form method="POST" action="{{ route('review.store') }}" class="p-8 space-y-6">
            @csrf

            @if (session('success'))
                <div class="p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-xl"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
                    <ul class="text-red-700 text-sm list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Nama</label>
                <input id="name" name="nama" type="text" required maxlength="100"
                    value="{{ old('nama', $user->Nama_Pengguna ?? '') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white">
            </div>

            <div>
                <label for="review" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Ulasan Anda</label>
                <textarea id="review" name="ulasan" rows="5" required maxlength="1000"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl resize-none focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white">{{ old('ulasan') }}</textarea>
            </div>

            <div class="text-center">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-8 py-3 rounded-full shadow transition">
                    Kirim Ulasan <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
