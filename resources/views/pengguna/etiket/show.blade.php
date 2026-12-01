@extends('layouts.pengguna')

@section('title')
E-Tiket {{ $kode }}
@endsection

@section('content')
<div class="bg-gray-100 min-h-[75vh] py-8 px-4">
@php
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $maskNik = fn ($n) => strlen($n) > 10 ? substr($n, 0, 6) . str_repeat('•', strlen($n) - 10) . substr($n, -4) : $n;
@endphp

<div class="max-w-3xl mx-auto">
    {{-- Tombol aksi (tidak ikut ke PDF) --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('pengguna.riwayat') }}" class="text-gray-700 hover:text-gray-900 font-medium">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat
        </a>
        <button type="button" id="btnUnduh"
                class="bg-gray-800 hover:bg-gray-900 text-yellow-400 font-semibold px-5 py-2 rounded-lg shadow disabled:opacity-60">
            <i class="fas fa-file-pdf mr-1"></i> <span>Unduh PDF</span>
        </button>
    </div>

    {{-- ===================== E-TIKET ===================== --}}
    <div id="tiket" class="bg-white rounded-2xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gray-900 text-white px-8 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/Logo.png') }}" class="h-10" alt="Sampo">
                <div>
                    <p class="text-2xl font-bold font-serif leading-none">Sampo</p>
                    <p class="text-xs text-gray-400 mt-1">Smart City Sampang</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-yellow-400 font-bold tracking-widest text-lg">E-TIKET</p>
                <p class="text-xs text-gray-400">Tiket Masuk Wisata</p>
            </div>
        </div>

        {{-- Wisata + QR --}}
        <div class="px-8 py-6 grid grid-cols-3 gap-6 items-start">
            <div class="col-span-2 space-y-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">Destinasi</p>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $wisata->Nama_Wisata ?? '-' }}</h1>
                    <p class="text-sm text-gray-500 capitalize">{{ $wisata->Kategori ?? '' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-500">Tanggal Kunjungan</p>
                        <p class="font-bold text-gray-900">{{ $kunjungan->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-500">Jam Operasional</p>
                        <p class="font-bold text-gray-900">{{ $wisata->Jam_Operasional ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-500">Jumlah Tiket</p>
                        <p class="font-bold text-gray-900">{{ $penumpang->count() }} orang</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-500">Status</p>
                        <p class="font-bold text-green-700"><i class="fas fa-check-circle mr-1"></i>LUNAS</p>
                    </div>
                </div>
            </div>
            <div class="text-center">
                {{-- Catatan: jangan pakai inline-block di sini — html2canvas melukis latarnya menimpa QR di PDF --}}
                <div id="qr" class="mx-auto w-fit p-2 bg-white border rounded-lg"></div>
                <p class="text-xs text-gray-500 mt-2">Kode Booking</p>
                <p class="font-mono font-bold text-lg tracking-wider text-gray-900">{{ $kode }}</p>
            </div>
        </div>

        {{-- Sobekan tiket --}}
        <div class="relative h-6">
            <div class="absolute inset-x-8 top-1/2 border-t-2 border-dashed border-gray-300"></div>
            <div class="absolute -left-3 top-0 h-6 w-6 rounded-full bg-gray-100"></div>
            <div class="absolute -right-3 top-0 h-6 w-6 rounded-full bg-gray-100"></div>
        </div>

        {{-- Penumpang --}}
        <div class="px-8 py-5">
            <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">Data Penumpang</p>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="py-2 pr-2 font-medium w-8">No</th>
                    <th class="py-2 pr-2 font-medium">Nama</th>
                    <th class="py-2 pr-2 font-medium">NIK</th>
                    <th class="py-2 font-medium text-right">Kategori</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($penumpang as $i => $p)
                    <tr class="border-b last:border-0">
                        <td class="py-2 pr-2 text-gray-700">{{ $i + 1 }}</td>
                        <td class="py-2 pr-2 font-semibold text-gray-900">{{ $p->Nama ?? '-' }}</td>
                        <td class="py-2 pr-2 font-mono text-gray-700">{{ $maskNik($p->NIK) }}</td>
                        <td class="py-2 text-right">{{ (int) $p->ID_Kategori_Tiket === 1 ? 'Dewasa' : 'Anak-anak' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pemesan & pembayaran --}}
        <div class="px-8 pb-6 grid grid-cols-2 gap-6 text-sm">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">Pemesan</p>
                <p class="font-semibold text-gray-900">{{ $pemesan->Nama_Pengguna }}</p>
                <p class="text-gray-600">{{ $pemesan->Email }}</p>
                <p class="text-gray-600">{{ $pemesan->No_Telepon }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">Pembayaran</p>
                <div class="flex justify-between"><span class="text-gray-600">Tanggal pesan</span><span class="text-gray-900">{{ $dipesan->translatedFormat('d M Y') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-600">Metode</span><span class="text-gray-900">{{ $pembayaran->Metode_Pembayaran }}</span></div>
                <div class="flex justify-between font-bold mt-1 pt-1 border-t"><span>Total dibayar</span><span>{{ $rp($pembayaran->Total) }}</span></div>
            </div>
        </div>

        {{-- Ketentuan --}}
        <div class="px-8 py-4 bg-yellow-50 border-t border-yellow-100 text-xs text-gray-700">
            <p class="font-semibold mb-1">Ketentuan</p>
            <ul class="list-disc list-inside space-y-0.5">
                <li>Tunjukkan e-tiket ini (cetak atau di HP) beserta kartu identitas di loket masuk.</li>
                <li>E-tiket hanya berlaku pada tanggal kunjungan yang tertera.</li>
                <li>Anak-anak adalah penumpang berusia di bawah {{ \App\Models\Pengguna::UMUR_DEWASA }} tahun.</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // QR: qrcode.js menyembunyikan canvas miliknya secara async, jadi pikselnya disalin ke canvas sendiri
    (() => {
        const box = document.getElementById('qr'), tmp = document.createElement('div');
        new QRCode(tmp, { text: @json($kode), width: 240, height: 240, correctLevel: QRCode.CorrectLevel.M });
        const src = tmp.querySelector('canvas');
        const canvas = document.createElement('canvas');
        canvas.width = src.width; canvas.height = src.height;
        canvas.getContext('2d').drawImage(src, 0, 0);
        canvas.style.cssText = 'display:block;width:120px;height:120px';
        canvas.setAttribute('role', 'img');
        canvas.setAttribute('aria-label', 'QR {{ $kode }}');
        box.replaceChildren(canvas);
    })();

    document.getElementById('btnUnduh').addEventListener('click', async (e) => {
        const btn = e.currentTarget, label = btn.querySelector('span');
        btn.disabled = true; label.textContent = 'Menyiapkan PDF...';
        try {
            await html2pdf().set({
                margin: 8,
                filename: 'E-Tiket-{{ $kode }}.pdf',
                image: { type: 'jpeg', quality: 0.95 },
                html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
            }).from(document.getElementById('tiket')).save();
        } finally {
            btn.disabled = false; label.textContent = 'Unduh PDF';
        }
    });
</script>
</div>
@endsection
