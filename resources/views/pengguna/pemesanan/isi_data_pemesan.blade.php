@extends('layouts.pengguna')

@section('title')
Isi Data Penumpang
@endsection

@section('header_eyebrow', 'Pesan Tiket')
@section('header_title', 'Isi Data Penumpang')
@section('header_subtitle', 'Lengkapi data setiap penumpang — kategori tiket ditentukan otomatis dari umur')

@section('content')
<div class="py-12 px-4">
@php
    $input = 'mt-1 w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:bg-white transition';
    $pesan = $message ?: session('message');
    $sebagaiPenumpang = old('sebagai_penumpang', '1') === '1';
    $umurDewasa = \App\Models\Pengguna::UMUR_DEWASA;
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
@endphp
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-900 mb-2">
        Form Pemesanan
        @if($wisata)
            untuk <span class='text-yellow-600'>{{ $wisata }}</span>
        @endif
    </h2>
    <p class="w-fit mx-auto text-center text-gray-700 text-sm mb-8 bg-white rounded-full shadow px-5 py-2">
        <i class="fas fa-calendar-day text-yellow-600 mr-1"></i>Berkunjung {{ $tanggal_kunjungan->translatedFormat('l, d F Y') }}
        · {{ $jumlah }} tiket
        · <a href="{{ route('pengguna.pemesanan.pesan_tiket', ['wisata' => $wisata]) }}" class="underline text-yellow-700 hover:text-yellow-900">ubah</a>
    </p>

    @if(!empty($pesan))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl">{{ $pesan }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
            <ul class="text-red-700 text-sm list-disc list-inside">
                @foreach ($errors->unique() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengguna.pemesanan.simpan') }}" id="formPesan" class="space-y-6">
        @csrf

        {{-- ================= DETAIL PEMESAN (pemilik akun) ================= --}}
        <section class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-gray-800 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white"><i class="fas fa-id-card text-yellow-400 mr-2"></i>Detail Pemesan</h3>
                <a href="{{ route('pengguna.profil') }}" class="text-sm text-yellow-400 hover:text-yellow-300 underline">Ubah profil</a>
            </div>
            <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div><p class="text-gray-500">Nama Lengkap</p><p class="font-semibold text-gray-800">{{ $profil->Nama_Pengguna }}</p></div>
                <div><p class="text-gray-500">NIK</p><p class="font-semibold text-gray-800 font-mono">{{ $profil->NIK }}</p></div>
                <div><p class="text-gray-500">Email</p><p class="font-semibold text-gray-800">{{ $profil->Email }}</p></div>
                <div><p class="text-gray-500">Nomor HP</p><p class="font-semibold text-gray-800">{{ $profil->No_Telepon }}</p></div>
            </div>

            {{-- Switch "Tambahkan sebagai penumpang" --}}
            <label for="sebagaiPenumpang" class="mx-6 mb-6 flex items-center justify-between gap-4 bg-yellow-50 border border-yellow-200 rounded-2xl px-5 py-4 cursor-pointer select-none">
                <div>
                    <p class="font-semibold text-gray-800">Tambahkan sebagai penumpang</p>
                    <p class="text-xs text-gray-500">Aktifkan jika kamu ikut berkunjung. Matikan jika hanya memesankan untuk orang lain.</p>
                </div>
                <input type="hidden" name="sebagai_penumpang" value="0">
                <input type="checkbox" id="sebagaiPenumpang" name="sebagai_penumpang" value="1" class="peer sr-only" @checked($sebagaiPenumpang)>
                <span class="relative shrink-0 w-12 h-7 rounded-full bg-gray-300 peer-checked:bg-yellow-500 transition
                             after:content-[''] after:absolute after:top-1 after:left-1 after:w-5 after:h-5 after:bg-white after:rounded-full after:shadow after:transition
                             peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-yellow-600"></span>
            </label>
        </section>

        {{-- ================= DATA PENUMPANG ================= --}}
        <section class="space-y-4">
            <p class="eyebrow eyebrow-left text-gray-500 text-xs font-semibold uppercase px-1"><i class="fas fa-users text-yellow-500 mr-1"></i>Data Penumpang</p>

            @for ($i = 0; $i < $jumlah; $i++)
                <div class="penumpang bg-white rounded-3xl shadow-lg p-6 border-l-4 border-yellow-500" data-index="{{ $i }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h4 class="font-bold text-gray-900"><span class="inline-flex h-7 w-7 mr-2 items-center justify-center rounded-full bg-gray-800 text-yellow-400 text-xs">{{ $i + 1 }}</span>Penumpang {{ $i + 1 }}</h4>
                        <span class="badge-kategori text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-500">Kategori: —</span>
                    </div>

                    @if ($i === 0)
                        {{-- Tampilan saat switch ON: data dari profil --}}
                        <div class="mode-profil grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm {{ $sebagaiPenumpang ? '' : 'hidden' }}"
                             data-tgl="{{ $profil->Tanggal_Lahir?->toDateString() }}">
                            <div><p class="text-gray-500">Nama Lengkap</p><p class="font-semibold text-gray-800">{{ $profil->Nama_Pengguna }}</p></div>
                            <div><p class="text-gray-500">NIK</p><p class="font-semibold text-gray-800 font-mono">{{ $profil->NIK }}</p></div>
                            <div><p class="text-gray-500">Tanggal Lahir</p><p class="font-semibold text-gray-800">{{ $profil->Tanggal_Lahir?->translatedFormat('d F Y') }}</p></div>
                            <div><p class="text-gray-500">Umur</p><p class="font-semibold text-gray-800">{{ $profil->umur }} tahun</p></div>
                            <p class="sm:col-span-2 text-xs text-yellow-800"><i class="fas fa-user-check mr-1"></i>Terisi otomatis dari profil kamu</p>
                        </div>
                    @endif

                    {{-- Input manual --}}
                    <div class="mode-manual grid grid-cols-1 sm:grid-cols-2 gap-4 {{ $i === 0 && $sebagaiPenumpang ? 'hidden' : '' }}">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Nama Lengkap</label>
                            <input type="text" name="penumpang[{{ $i }}][nama]" value="{{ old("penumpang.$i.nama") }}" required maxlength="100"
                                   placeholder="Sesuai KTP / kartu identitas" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">NIK</label>
                            <input type="text" name="penumpang[{{ $i }}][nik]" value="{{ old("penumpang.$i.nik") }}" required
                                   inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="NIK harus 16 digit angka"
                                   placeholder="16 digit" class="{{ $input }} font-mono nik-input">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal Lahir</label>
                            <input type="date" name="penumpang[{{ $i }}][tanggal_lahir]" value="{{ old("penumpang.$i.tanggal_lahir") }}" required
                                   max="{{ today()->toDateString() }}" class="{{ $input }} tgl-input">
                            <p class="umur-info text-xs text-gray-500 mt-1">&nbsp;</p>
                        </div>
                    </div>
                </div>
            @endfor
        </section>

        {{-- ================= RINGKASAN ================= --}}
        <section class="bg-gray-800 text-white rounded-3xl shadow-xl p-6">
            <h3 class="text-lg font-bold mb-3"><i class="fas fa-receipt text-yellow-400 mr-2"></i>Ringkasan Harga</h3>
            <div class="space-y-1 text-sm text-gray-300">
                <div class="flex justify-between"><span>Dewasa (<span id="nDewasa">0</span> × {{ $rp($harga_dewasa) }})</span><span id="tDewasa">Rp 0</span></div>
                <div class="flex justify-between"><span>Anak-anak (<span id="nAnak">0</span> × {{ $rp($harga_anak) }})</span><span id="tAnak">Rp 0</span></div>
                <div class="flex justify-between font-bold text-lg text-yellow-400 border-t border-gray-700 pt-3 mt-3"><span>Subtotal tiket</span><span id="tTotal">Rp 0</span></div>
            </div>
            <p class="text-xs text-gray-400 mt-3"><i class="fas fa-info-circle mr-1"></i>Kategori otomatis dari umur: {{ $umurDewasa }} tahun ke atas = Dewasa, di bawah {{ $umurDewasa }} tahun = Anak-anak. Biaya layanan & voucher dihitung di halaman pembayaran.</p>
        </section>

        <div class="text-center">
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold uppercase tracking-wide text-sm px-7 py-3 rounded-full shadow transition">
                Lanjut ke Pembayaran <i class="fas fa-arrow-right ml-1"></i>
            </button>
        </div>
    </form>
</div>

<script>
(() => {
    const UMUR_DEWASA = {{ $umurDewasa }};
    const HARGA = { dewasa: {{ (int) $harga_dewasa }}, anak: {{ (int) $harga_anak }} };
    const rp = v => 'Rp ' + v.toLocaleString('id-ID');
    const sw = document.getElementById('sebagaiPenumpang');

    function umurDari(tgl) {
        if (!tgl) return null;
        const lahir = new Date(tgl + 'T00:00:00'), now = new Date();
        let u = now.getFullYear() - lahir.getFullYear();
        if (now.getMonth() < lahir.getMonth() || (now.getMonth() === lahir.getMonth() && now.getDate() < lahir.getDate())) u--;
        return u >= 0 ? u : null;
    }

    function render() {
        let dewasa = 0, anak = 0;
        document.querySelectorAll('.penumpang').forEach(card => {
            const isProfil = card.dataset.index === '0' && sw.checked;
            const manual = card.querySelector('.mode-manual');
            const profil = card.querySelector('.mode-profil');

            // Switch ON: penumpang 1 dari profil, input manual dinonaktifkan (tidak ikut terkirim)
            if (profil) profil.classList.toggle('hidden', !isProfil);
            manual.classList.toggle('hidden', isProfil);
            manual.querySelectorAll('input').forEach(inp => inp.disabled = isProfil);

            const tgl = isProfil ? profil.dataset.tgl : manual.querySelector('.tgl-input').value;
            const umur = umurDari(tgl);
            const info = manual.querySelector('.umur-info');
            const badge = card.querySelector('.badge-kategori');

            if (umur === null) {
                info.innerHTML = '&nbsp;';
                badge.className = 'badge-kategori text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-500';
                badge.textContent = 'Kategori: —';
                return;
            }
            const isDewasa = umur >= UMUR_DEWASA;
            isDewasa ? dewasa++ : anak++;
            info.textContent = `Umur: ${umur} tahun`;
            badge.className = 'badge-kategori text-xs font-semibold px-3 py-1 rounded-full ' + (isDewasa ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800');
            badge.textContent = `${isDewasa ? 'Dewasa' : 'Anak-anak'} · ${umur} th · ${rp(isDewasa ? HARGA.dewasa : HARGA.anak)}`;
        });
        document.getElementById('nDewasa').textContent = dewasa;
        document.getElementById('nAnak').textContent = anak;
        document.getElementById('tDewasa').textContent = rp(dewasa * HARGA.dewasa);
        document.getElementById('tAnak').textContent = rp(anak * HARGA.anak);
        document.getElementById('tTotal').textContent = rp(dewasa * HARGA.dewasa + anak * HARGA.anak);
    }

    sw.addEventListener('change', render);
    document.querySelectorAll('.tgl-input').forEach(inp => inp.addEventListener('input', render));
    document.querySelectorAll('.nik-input').forEach(inp => inp.addEventListener('input', () => inp.value = inp.value.replace(/\D/g, '').slice(0, 16)));
    render();
})();
</script>
</div>
@endsection
