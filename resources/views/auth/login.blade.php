<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
@php
    // Tab aktif: "daftar" bila diminta lewat ?tab=daftar atau bila form daftar gagal validasi
    $tabDaftar = request('tab') === 'daftar' || old('form') === 'daftar';
    $input = 'w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white transition';
    $ikon = 'absolute left-4 top-1/2 -translate-y-1/2 text-gray-400';
@endphp
<body class="min-h-screen bg-gray-900 lg:bg-gray-100" data-tab-awal="{{ $tabDaftar ? 'daftar' : 'login' }}">
<div class="min-h-screen grid lg:grid-cols-2">

    {{-- ================= PANEL KIRI: FOTO & BRAND ================= --}}
    <div class="relative hidden lg:flex flex-col justify-between p-12 text-white bg-gray-900 overflow-hidden">
        @if ($hero)
            <div class="absolute inset-0 bg-center bg-cover" style="background-image:url('{{ $hero }}')"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/80 via-gray-900/60 to-gray-900/90"></div>
        <div class="absolute -top-24 -right-24 h-80 w-80 rounded-full border-[40px] border-yellow-500/10"></div>

        <a href="{{ url('/') }}" class="relative flex items-center gap-3">
            <img src="{{ asset('img/Logo.png') }}" class="h-12" alt="Logo">
            <span class="text-3xl font-semibold font-serif">Sampo</span>
        </a>

        <div class="relative max-w-md">
            <p class="text-yellow-400 font-semibold tracking-[.2em] uppercase text-sm">Smart City Sampang</p>
            <h1 class="mt-3 text-4xl xl:text-5xl font-bold uppercase leading-tight">Rasakan Pesona Wisata <span class="text-yellow-400">Sampang</span></h1>
            <p class="mt-4 text-gray-200">Temukan destinasi terbaik, pesan tiket secara online, dan simpan e-tiketmu dalam satu tempat.</p>
            <ul class="mt-8 space-y-3 text-sm text-gray-200">
                <li><i class="fas fa-wand-magic-sparkles text-yellow-400 w-6"></i>Rekomendasi wisata sesuai preferensi</li>
                <li><i class="fas fa-ticket text-yellow-400 w-6"></i>Pesan tiket tanpa antre di loket</li>
                <li><i class="fas fa-qrcode text-yellow-400 w-6"></i>E-tiket ber-QR, bisa diunduh PDF</li>
            </ul>
        </div>

        <p class="relative text-xs text-gray-400">&copy; {{ date('Y') }} Sampo — Smart City Sampang</p>
    </div>

    {{-- ================= PANEL KANAN: FORM ================= --}}
    <div class="flex items-center justify-center px-5 py-10">
        <div class="w-full max-w-md">
            {{-- Brand untuk layar kecil --}}
            <div class="lg:hidden flex items-center justify-center gap-3 text-white mb-8">
                <img src="{{ asset('img/Logo.png') }}" class="h-12" alt="Logo">
                <span class="text-3xl font-semibold font-serif">Sampo</span>
            </div>

            <div class="bg-white rounded-3xl shadow-2xl p-8">
                {{-- Tab --}}
                <div class="grid grid-cols-2 bg-gray-100 rounded-full p-1 mb-7" role="tablist">
                    <button type="button" data-tab="login" class="tab-btn py-2.5 rounded-full text-sm font-bold uppercase tracking-wide transition">Masuk</button>
                    <button type="button" data-tab="daftar" class="tab-btn py-2.5 rounded-full text-sm font-bold uppercase tracking-wide transition">Daftar</button>
                </div>

                @if (session('success'))
                    <div class="mb-5 p-3 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-xl text-sm"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl text-sm">
                        @foreach ($errors->all() as $error)
                            <p><i class="fas fa-circle-exclamation mr-2"></i>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- ===== LOGIN ===== --}}
                <form id="panel-login" method="POST" action="/login" class="tab-panel space-y-4">
                    @csrf
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Selamat datang kembali</h2>
                    </div>
                    <div class="relative">
                        <i class="fas fa-envelope {{ $ikon }}"></i>
                        <input type="email" name="email" value="{{ old('form') !== 'daftar' ? old('email') : '' }}" placeholder="Email" required autocomplete="email" class="{{ $input }}">
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock {{ $ikon }}"></i>
                        <input type="password" name="password" placeholder="Password" required autocomplete="current-password" class="{{ $input }} pr-12 pw">
                        <button type="button" class="toggle-pw absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700" aria-label="Tampilkan password"><i class="fas fa-eye"></i></button>
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide py-3 rounded-full shadow transition">
                        Masuk <i class="fas fa-arrow-right"></i>
                    </button>
                    <p class="text-center text-sm text-gray-500">Belum punya akun? <button type="button" data-tab="daftar" class="tab-link font-semibold text-gray-900 hover:text-yellow-600">Daftar sekarang</button></p>
                </form>

                {{-- ===== DAFTAR (WISATAWAN) ===== --}}
                <form id="panel-daftar" method="POST" action="/register" class="tab-panel space-y-4">
                    @csrf
                    <input type="hidden" name="form" value="daftar">
                    <input type="hidden" name="role" value="pengguna">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Buat akun wisatawan</h2>
                    </div>
                    <div class="relative">
                        <i class="fas fa-user {{ $ikon }}"></i>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Pengguna" required maxlength="100" class="{{ $input }}">
                    </div>
                    <div class="relative">
                        <i class="fas fa-envelope {{ $ikon }}"></i>
                        <input type="email" name="email" value="{{ old('form') === 'daftar' ? old('email') : '' }}" placeholder="Email" required autocomplete="email" class="{{ $input }}">
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock {{ $ikon }}"></i>
                        <input type="password" name="password" placeholder="Password (min. 6 karakter)" required minlength="6" autocomplete="new-password" class="{{ $input }} pr-12 pw">
                        <button type="button" class="toggle-pw absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700" aria-label="Tampilkan password"><i class="fas fa-eye"></i></button>
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock {{ $ikon }}"></i>
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required minlength="6" autocomplete="new-password" class="{{ $input }}">
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-900 text-yellow-400 font-bold uppercase tracking-wide py-3 rounded-full shadow transition">
                        Daftar <i class="fas fa-user-plus"></i>
                    </button>
                    <p class="text-center text-sm text-gray-500">Sudah punya akun? <button type="button" data-tab="login" class="tab-link font-semibold text-gray-900 hover:text-yellow-600">Masuk</button></p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const aktifkan = tab => {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('hidden', p.id !== 'panel-' + tab));
        document.querySelectorAll('.tab-btn').forEach(b => {
            const on = b.dataset.tab === tab;
            b.classList.toggle('bg-gray-800', on); b.classList.toggle('text-yellow-400', on); b.classList.toggle('shadow', on);
            b.classList.toggle('text-gray-500', !on);
            b.setAttribute('aria-selected', on);
        });
    };
    document.querySelectorAll('[data-tab]').forEach(b => b.addEventListener('click', () => aktifkan(b.dataset.tab)));
    document.querySelectorAll('.toggle-pw').forEach(btn => btn.addEventListener('click', () => {
        const inp = btn.parentElement.querySelector('.pw');
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        btn.innerHTML = `<i class="fas ${show ? 'fa-eye-slash' : 'fa-eye'}"></i>`;
    }));
    aktifkan(document.body.dataset.tabAwal || 'login');
})();
</script>
</body>
</html>
