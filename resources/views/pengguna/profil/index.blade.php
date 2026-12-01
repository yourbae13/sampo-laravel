@extends('layouts.pengguna')

@section('title')
Profil Saya
@endsection

@section('header_eyebrow', 'Akun Saya')
@section('header_title', 'Profil Saya')
@section('header_subtitle', 'Lengkapi data diri sekali, lalu data pemesan terisi otomatis setiap kali memesan tiket.')

@section('content')
<div>
@php
    $input = 'w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 focus:bg-white transition';
    $lengkap = $user->profilLengkap();
@endphp



<main class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto">
        @if (session('warning'))
            <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-900 rounded-xl shadow-sm">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}
            </div>
        @endif
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-xl shadow-sm">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="relative bg-gray-800 px-7 py-6 flex items-center gap-4 overflow-hidden">
                <div class="absolute -top-12 -right-12 h-40 w-40 rounded-full border-[22px] border-yellow-500/10"></div>
                <div class="relative h-16 w-16 rounded-2xl bg-yellow-500 text-gray-900 flex items-center justify-center text-3xl font-bold shadow-lg">
                    {{ strtoupper(mb_substr($user->Nama_Pengguna ?: 'P', 0, 1)) }}
                </div>
                <div class="relative min-w-0">
                    <h2 class="text-xl font-bold text-white truncate">{{ $user->Nama_Pengguna ?: 'Pengguna' }}</h2>
                    <p class="text-gray-300 text-sm truncate">{{ $user->Email }}</p>
                </div>
                <span class="relative ml-auto shrink-0 px-3 py-1 text-xs font-semibold rounded-full {{ $lengkap ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    <i class="fas {{ $lengkap ? 'fa-check' : 'fa-clock' }} mr-1"></i>{{ $lengkap ? 'Profil lengkap' : 'Belum lengkap' }}
                </span>
            </div>

            <form method="POST" action="{{ route('pengguna.profil.update') }}" class="p-7 space-y-5">
                @csrf
                @method('PUT')

                <p class="text-sm text-gray-700 bg-yellow-50 border border-yellow-100 rounded-xl p-3">
                    <i class="fas fa-info-circle text-yellow-600 mr-1"></i>
                    Data ini dipakai sebagai <b>Detail Pemesan</b>, dan otomatis menjadi data penumpang jika kamu mengaktifkan
                    <b>"Tambahkan sebagai penumpang"</b> saat memesan.
                </p>

                <div>
                    <label for="Nama_Pengguna" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="Nama_Pengguna" name="Nama_Pengguna" required maxlength="100"
                           value="{{ old('Nama_Pengguna', $user->Nama_Pengguna) }}" placeholder="Sesuai KTP" class="{{ $input }}">
                    @error('Nama_Pengguna')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="NIK" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">NIK <span class="text-red-500">*</span></label>
                        <input type="text" id="NIK" name="NIK" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}"
                               value="{{ old('NIK', $user->NIK) }}" placeholder="16 digit" class="{{ $input }} font-mono">
                        @error('NIK')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="Tanggal_Lahir" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" id="Tanggal_Lahir" name="Tanggal_Lahir" required max="{{ today()->toDateString() }}"
                               value="{{ old('Tanggal_Lahir', $user->Tanggal_Lahir?->toDateString()) }}" class="{{ $input }}">
                        <p id="umurInfo" class="text-xs text-gray-500 mt-1">&nbsp;</p>
                        @error('Tanggal_Lahir')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="No_Telepon" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Nomor HP <span class="text-red-500">*</span></label>
                    <input type="tel" id="No_Telepon" name="No_Telepon" required maxlength="20"
                           value="{{ old('No_Telepon', $user->No_Telepon) }}" placeholder="081234567890" class="{{ $input }}">
                    @error('No_Telepon')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Email</label>
                    <input type="email" value="{{ $user->Email }}" disabled class="{{ $input }} bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
                        <i class="fas fa-save mr-1"></i> Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>


<script>
    // NIK hanya angka
    document.getElementById('NIK').addEventListener('input', e => e.target.value = e.target.value.replace(/\D/g, '').slice(0, 16));

    // Umur otomatis dari tanggal lahir s/d hari ini
    const tgl = document.getElementById('Tanggal_Lahir'), info = document.getElementById('umurInfo');
    function hitungUmur() {
        if (!tgl.value) { info.innerHTML = '&nbsp;'; return; }
        const lahir = new Date(tgl.value + 'T00:00:00'), now = new Date();
        let u = now.getFullYear() - lahir.getFullYear();
        if (now.getMonth() < lahir.getMonth() || (now.getMonth() === lahir.getMonth() && now.getDate() < lahir.getDate())) u--;
        info.textContent = u >= 0 ? `Umur: ${u} tahun · tiket ${u >= {{ \App\Models\Pengguna::UMUR_DEWASA }} ? 'Dewasa' : 'Anak-anak'}` : '';
    }
    tgl.addEventListener('input', hitungUmur); hitungUmur();
</script>
</div>
@endsection
