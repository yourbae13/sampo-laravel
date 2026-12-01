@extends('layouts.pengelola')

@section('title', 'Analisis Tren Kunjungan')
@section('page_title', 'Analisis Tren Kunjungan')
@section('page_subtitle', 'Tren tiket terjual dan pendapatan per periode berdasarkan transaksi berhasil')

@php
    $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
    $num = fn ($v, $d = 0) => number_format($v, $d, ',', '.');
    $pct = function ($g, $suffix = '') {
        if ($g === null) return '<span class="text-gray-400">—</span>';
        $cls = $g > 0 ? 'text-green-600' : ($g < 0 ? 'text-red-600' : 'text-gray-500');
        $ico = $g > 0 ? 'fa-arrow-up' : ($g < 0 ? 'fa-arrow-down' : 'fa-minus');
        return '<span class="font-medium ' . $cls . '"><i class="fas ' . $ico . ' mr-1 text-xs"></i>'
            . number_format(abs($g), 1, ',', '.') . '%' . $suffix . '</span>';
    };
    $jenisLabel = ['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'];
    $satuan = ['harian' => 'hari', 'mingguan' => 'minggu', 'bulanan' => 'bulan'];
    // Jenis periode aktif (dikirim controller saat hasil ada; default harian agar selalu terdefinisi)
    $jenis = (string) ($jenis ?? $filter['periode'] ?? 'harian');
@endphp

@section('content')

@if ($wisataList->isEmpty())
    {{-- UC-02 alternatif: tidak ada destinasi terdaftar --}}
    <div class="bg-white rounded-xl shadow-md p-10 text-center">
        <i class="fas fa-chart-line text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-800">Belum ada destinasi yang dapat dianalisis</h3>
        <p class="text-gray-500 mt-2">Tambahkan wisata terlebih dahulu agar transaksi tiketnya dapat dianalisis.</p>
        <a href="{{ route('pengelola.wisata.create') }}" class="inline-block mt-6 bg-gray-800 hover:bg-gray-900 text-white font-medium px-5 py-2 rounded-lg">
            <i class="fas fa-plus mr-1"></i> Tambah Wisata
        </a>
    </div>
@else

{{-- ========================= FILTER (UC-02) ========================= --}}
<form method="GET" action="{{ route('pengelola.analisis.index') }}" id="filterForm" class="bg-white rounded-xl shadow-md p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-12 gap-4 items-end">
        <div class="xl:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Destinasi</label>
            <select name="id_wisata" class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
                @foreach ($wisataList as $w)
                    <option value="{{ $w->ID_Wisata }}" @selected($filter['id_wisata'] == $w->ID_Wisata)>
                        {{ $w->Nama_Wisata }}{{ $w->status !== 'approved' ? ' (' . $w->status . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="xl:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
            <div class="flex rounded-lg border overflow-hidden">
                @foreach ($jenisLabel as $val => $lbl)
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="periode" value="{{ $val }}" class="peer sr-only" @checked($filter['periode'] === $val)>
                        <span class="block text-center py-2 text-sm peer-checked:bg-gray-800 peer-checked:text-white hover:bg-gray-100 peer-checked:hover:bg-gray-800 transition">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="xl:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Dari tanggal</label>
            <input type="date" name="dari" id="dari" value="{{ $filter['dari'] }}" class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
        </div>
        <div class="xl:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Sampai tanggal</label>
            <input type="date" name="sampai" id="sampai" value="{{ $filter['sampai'] }}" class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
        </div>

        <div class="xl:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Bandingkan dengan</label>
            <select name="pembanding" class="w-full px-3 py-2 border rounded-lg focus:ring-gray-500 focus:border-gray-500">
                <option value="">— Tidak ada —</option>
                @foreach ($wisataList as $w)
                    @continue($w->ID_Wisata == $filter['id_wisata'])
                    <option value="{{ $w->ID_Wisata }}" @selected($filter['pembanding'] == $w->ID_Wisata)>{{ $w->Nama_Wisata }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
        <div class="flex flex-wrap gap-2 text-sm">
            <span class="text-gray-500 self-center mr-1">Cepat:</span>
            <button type="button" data-preset="7" data-jenis="harian" class="preset px-3 py-1 rounded-full border hover:bg-gray-100">7 hari</button>
            <button type="button" data-preset="30" data-jenis="harian" class="preset px-3 py-1 rounded-full border hover:bg-gray-100">30 hari</button>
            <button type="button" data-preset="90" data-jenis="mingguan" class="preset px-3 py-1 rounded-full border hover:bg-gray-100">3 bulan</button>
            <button type="button" data-preset="365" data-jenis="bulanan" class="preset px-3 py-1 rounded-full border hover:bg-gray-100">12 bulan</button>
        </div>
        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-medium px-6 py-2 rounded-lg">
            <i class="fas fa-filter mr-1"></i> Terapkan
        </button>
    </div>
</form>

@foreach ($errorsFilter as $err)
    <div class="mt-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded"><i class="fas fa-exclamation-circle mr-2"></i>{{ $err }}</div>
@endforeach

@if (!empty($pesanBanding))
    <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded"><i class="fas fa-exclamation-triangle mr-2"></i>{{ $pesanBanding }}</div>
@endif

@if ($hasil)
    @php
        $r = $hasil['ringkasan'];
        $periode = $hasil['periode'];
    @endphp

    @if ($hasil['kosong'])
        {{-- UC-03 alternatif: data transaksi kosong --}}
        <div class="mt-6 bg-white rounded-xl shadow-md p-10 text-center">
            <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-bold text-gray-800">Data tidak tersedia pada periode terpilih</h3>
            <p class="text-gray-500 mt-1">Tidak ada transaksi berstatus berhasil untuk <b>{{ $wisata->Nama_Wisata }}</b>
                pada {{ $mulai->translatedFormat('d M Y') }} – {{ $akhir->translatedFormat('d M Y') }}.</p>
            <p class="text-gray-500 text-sm mt-1">Coba perluas rentang tanggal, misalnya “12 bulan”.</p>
        </div>
    @else

    {{-- ========================= KARTU RINGKASAN ========================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mt-6">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Tiket Terjual</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $num($r['total_tiket']) }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg"><i class="fas fa-ticket-alt text-blue-500 text-xl"></i></div>
            </div>
            <p class="mt-3 text-sm">{!! $pct($r['perubahan_tiket']) !!} <span class="text-gray-500">vs {{ $num($r['sebelumnya']['tiket']) }} tiket periode sebelumnya</span></p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pendapatan</p>
                    <h3 class="text-2xl font-bold mt-2">{{ $rp($r['total_pendapatan']) }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-lg"><i class="fas fa-wallet text-green-500 text-xl"></i></div>
            </div>
            <p class="mt-3 text-sm">{!! $pct($r['perubahan_pendapatan']) !!} <span class="text-gray-500">vs periode sebelumnya</span></p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div class="min-w-0">
                    <p class="text-gray-500 text-sm">Periode Tertinggi</p>
                    <h3 class="text-lg font-bold mt-2 leading-snug">{{ $r['puncak']['label'] ?? '—' }}</h3>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg"><i class="fas fa-trophy text-yellow-500 text-xl"></i></div>
            </div>
            <p class="mt-3 text-sm text-gray-500">{{ $num($r['puncak']['tiket'] ?? 0) }} tiket · {{ $rp($r['puncak']['pendapatan'] ?? 0) }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex justify-between items-start">
                <div class="min-w-0">
                    <p class="text-gray-500 text-sm">Tanggal Pembelian Tertinggi</p>
                    <h3 class="text-lg font-bold mt-2 leading-snug">{{ $r['tanggal_tertinggi'] ? $r['tanggal_tertinggi']['tanggal']->translatedFormat('l, d M Y') : '—' }}</h3>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg"><i class="fas fa-calendar-day text-purple-500 text-xl"></i></div>
            </div>
            <p class="mt-3 text-sm text-gray-500">{{ $num($r['tanggal_tertinggi']['tiket'] ?? 0) }} tiket dalam satu hari</p>
        </div>
    </div>

    {{-- ========================= INSIGHT ========================= --}}
    <div class="mt-6 bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-3"><i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Ringkasan Tren</h3>
        <ul class="space-y-2 text-gray-700 text-sm">
            <li>
                @if ($r['arah'] === 'naik')
                    <i class="fas fa-arrow-trend-up text-green-600 mr-2"></i>Tren kunjungan <b class="text-green-700">meningkat</b> pada paruh akhir rentang dibanding paruh awal.
                @elseif ($r['arah'] === 'turun')
                    <i class="fas fa-arrow-trend-down text-red-600 mr-2"></i>Tren kunjungan <b class="text-red-700">menurun</b> pada paruh akhir rentang dibanding paruh awal.
                @else
                    <i class="fas fa-minus text-gray-500 mr-2"></i>Tren kunjungan relatif <b>stabil</b> sepanjang rentang terpilih.
                @endif
            </li>
            <li><i class="fas fa-chart-bar text-gray-500 mr-2"></i>Rata-rata <b>{{ $num($r['rata_tiket'], 1) }}</b> tiket per {{ $satuan[$jenis] }}
                dari {{ $num($r['total_transaksi']) }} transaksi; {{ $r['periode_aktif'] }} dari {{ count($periode) }} {{ $satuan[$jenis] }} memiliki penjualan.</li>
            @if ($r['terendah'] && $r['terendah'] !== $r['puncak'])
                <li><i class="fas fa-arrow-down text-gray-500 mr-2"></i>Penjualan terendah (selain periode tanpa transaksi): <b>{{ $r['terendah']['label'] }}</b> dengan {{ $num($r['terendah']['tiket']) }} tiket.</li>
            @endif
            <li><i class="fas fa-calendar-alt text-gray-500 mr-2"></i>Periode pembanding: {{ $r['sebelumnya']['mulai']->translatedFormat('d M Y') }} – {{ $r['sebelumnya']['akhir']->translatedFormat('d M Y') }}.</li>
        </ul>
    </div>

    {{-- ========================= GRAFIK ========================= --}}
    <div class="mt-6 bg-white rounded-xl shadow-md p-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800" id="chartTitle">Tren Tiket Terjual {{ $jenisLabel[$jenis] }}</h3>
                <p class="text-sm text-gray-500">{{ $wisata->Nama_Wisata }} · {{ $mulai->translatedFormat('d M Y') }} – {{ $akhir->translatedFormat('d M Y') }} · berdasarkan tanggal pemesanan</p>
            </div>
            <div class="flex rounded-lg border overflow-hidden text-sm" role="group">
                <button type="button" data-metric="tiket" class="metric px-4 py-2 bg-gray-800 text-white">Tiket</button>
                <button type="button" data-metric="pendapatan" class="metric px-4 py-2 hover:bg-gray-100">Pendapatan</button>
            </div>
        </div>
        @php
            // Data grafik dikirim lewat atribut data-chart, lalu dibaca JavaScript dengan JSON.parse
            $chartData = [
                'utama'       => array_map(fn ($p) => ['label' => $p['label'], 'pendek' => $p['label_pendek'], 'tiket' => $p['tiket'], 'pendapatan' => $p['pendapatan'], 'puncak' => $p['puncak']], $periode),
                'banding'     => ($banding && !$banding['kosong']) ? array_map(fn ($p) => ['tiket' => $p['tiket'], 'pendapatan' => $p['pendapatan']], $banding['periode']) : null,
                'namaUtama'   => $wisata->Nama_Wisata,
                'namaBanding' => $wisataBanding->Nama_Wisata ?? null,
                'jenisLabel'  => $jenisLabel[$jenis],
            ];
        @endphp
        <div class="h-80"><canvas id="trenChart" aria-label="Grafik tren kunjungan" role="img" data-chart='@json($chartData)'></canvas></div>
        <p class="text-xs text-gray-500 mt-3">Titik besar menandai periode puncak (penjualan tiket tertinggi).</p>
    </div>

    {{-- ========================= PERBANDINGAN (UC-04) ========================= --}}
    @if ($banding && !$banding['kosong'])
        @php $rb = $banding['ringkasan']; @endphp
        <div class="mt-6 bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-xl font-bold text-gray-800">Perbandingan Antardestinasi</h3>
                <p class="text-sm text-gray-500">Periode yang sama: {{ $mulai->translatedFormat('d M Y') }} – {{ $akhir->translatedFormat('d M Y') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Indikator</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="inline-block w-3 h-3 rounded-full align-middle mr-1" style="background:#2563eb"></span>{{ $wisata->Nama_Wisata }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="inline-block w-3 h-3 rounded-full align-middle mr-1" style="background:#d97706"></span>{{ $wisataBanding->Nama_Wisata }}</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @php $barisBanding = [
                        ['Total tiket terjual', $num($r['total_tiket']), $num($rb['total_tiket']), $r['total_tiket'] <=> $rb['total_tiket']],
                        ['Total pendapatan', $rp($r['total_pendapatan']), $rp($rb['total_pendapatan']), $r['total_pendapatan'] <=> $rb['total_pendapatan']],
                        ['Jumlah transaksi', $num($r['total_transaksi']), $num($rb['total_transaksi']), $r['total_transaksi'] <=> $rb['total_transaksi']],
                        ['Rata-rata tiket / ' . $satuan[$jenis], $num($r['rata_tiket'], 1), $num($rb['rata_tiket'], 1), $r['rata_tiket'] <=> $rb['rata_tiket']],
                        ['Periode puncak', $r['puncak']['label'] ?? '—', $rb['puncak']['label'] ?? '—', 0],
                        ['Pertumbuhan tiket vs periode sebelumnya', $pct($r['perubahan_tiket']), $pct($rb['perubahan_tiket']), 0],
                    ]; @endphp
                    @foreach ($barisBanding as [$label, $a, $b, $cmp])
                        <tr>
                            <td class="px-6 py-3 text-gray-700">{{ $label }}</td>
                            <td class="px-6 py-3 text-right {{ $cmp > 0 ? 'font-bold text-gray-900' : 'text-gray-700' }}">{!! $a !!}</td>
                            <td class="px-6 py-3 text-right {{ $cmp < 0 ? 'font-bold text-gray-900' : 'text-gray-700' }}">{!! $b !!}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ========================= TABEL REKAP ========================= --}}
    <div class="mt-6 bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b flex flex-wrap justify-between items-center gap-2">
            <h3 class="text-xl font-bold text-gray-800">Rekap per Periode ({{ $jenisLabel[$jenis] }})</h3>
            <label class="text-sm text-gray-600 flex items-center gap-2">
                <input type="checkbox" id="hideZero" class="rounded"> Sembunyikan periode tanpa transaksi
            </label>
        </div>
        <div class="overflow-x-auto max-h-[32rem]">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 sticky top-0">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Transaksi</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tiket Terjual</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Perubahan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Peringkat</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @foreach ($periode as $p)
                    <tr class="{{ $p['puncak'] ? 'bg-yellow-50' : 'hover:bg-gray-50' }} {{ $p['tiket'] == 0 ? 'zero-row text-gray-400' : '' }}">
                        <td class="px-6 py-3 whitespace-nowrap">
                            {{ $p['label'] }}
                            @if ($p['puncak'])
                                <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-200 text-yellow-900"><i class="fas fa-trophy mr-1"></i>Puncak</span>
                            @endif
                            @if (!empty($p['parsial']))
                                <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600" title="Periode terpotong oleh rentang tanggal filter">belum lengkap</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-right">{{ $num($p['transaksi']) }}</td>
                        <td class="px-6 py-3 text-right font-medium {{ $p['tiket'] ? 'text-gray-900' : '' }}">{{ $num($p['tiket']) }}</td>
                        <td class="px-6 py-3 text-right">{{ $rp($p['pendapatan']) }}</td>
                        <td class="px-6 py-3 text-right whitespace-nowrap">{!! $pct($p['pertumbuhan']) !!}</td>
                        <td class="px-6 py-3 text-center">{{ $p['tiket'] > 0 ? '#' . $p['peringkat'] : '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="bg-gray-50 font-semibold text-gray-800">
                <tr>
                    <td class="px-6 py-3">Total</td>
                    <td class="px-6 py-3 text-right">{{ $num($r['total_transaksi']) }}</td>
                    <td class="px-6 py-3 text-right">{{ $num($r['total_tiket']) }}</td>
                    <td class="px-6 py-3 text-right">{{ $rp($r['total_pendapatan']) }}</td>
                    <td colspan="2"></td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <p class="mt-4 text-xs text-gray-400">
        Sumber: transaksi berstatus berhasil pada modul pemesanan SAMPO (read-only). Hasil agregasi disimpan ke tabel
        <code>agregasi_kunjungan</code> &amp; <code>indikator_tren</code>. Waktu proses {{ $durasi }} ms.
    </p>
    @endif
@endif
@endif
@endsection

@push('scripts')
<script>
// Preset rentang cepat
document.querySelectorAll('.preset').forEach(btn => btn.addEventListener('click', () => {
    const days = parseInt(btn.dataset.preset, 10);
    const end = new Date();
    const start = new Date(); start.setDate(end.getDate() - (days - 1));
    const fmt = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    document.getElementById('dari').value = fmt(start);
    document.getElementById('sampai').value = fmt(end);
    document.querySelector(`input[name=periode][value=${btn.dataset.jenis}]`).checked = true;
    document.getElementById('filterForm').submit();
}));

// Validasi sisi klien (UC-02): tanggal mulai > tanggal akhir
document.getElementById('filterForm')?.addEventListener('submit', e => {
    const d = document.getElementById('dari').value, s = document.getElementById('sampai').value;
    if (d && s && d > s) { e.preventDefault(); alert('Rentang tanggal tidak valid: tanggal mulai lebih besar dari tanggal akhir.'); }
});

document.getElementById('hideZero')?.addEventListener('change', e => {
    document.querySelectorAll('.zero-row').forEach(r => r.classList.toggle('hidden', e.target.checked));
});
</script>

@if ($hasil && !$hasil['kosong'])
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(() => {
    const kanvas = document.getElementById('trenChart');
    const { utama, banding, namaUtama, namaBanding, jenisLabel } = JSON.parse(kanvas.dataset.chart);
    const BLUE = '#2563eb', AMBER = '#d97706';

    const rupiah = v => 'Rp' + Math.round(v).toLocaleString('id-ID');
    const angka = v => v.toLocaleString('id-ID');

    function datasets(metric) {
        const vals = utama.map(p => p[metric]);
        const ds = [
            {
                label: namaUtama, data: vals, borderColor: BLUE, backgroundColor: BLUE,
                borderWidth: 2, tension: 0.25,
                pointRadius: utama.map(p => p.puncak ? 6 : (utama.length > 60 ? 0 : 3)),
                pointHoverRadius: 6, pointBorderColor: '#fff', pointBorderWidth: 2,
            },
        ];
        if (banding) {
            ds.push({
                label: namaBanding, data: banding.map(p => p[metric]), borderColor: AMBER, backgroundColor: AMBER,
                borderWidth: 2, tension: 0.25, pointRadius: utama.length > 60 ? 0 : 3,
                pointHoverRadius: 6, pointBorderColor: '#fff', pointBorderWidth: 2,
            });
        }
        return ds;
    }

    let metric = 'tiket';
    const chart = new Chart(document.getElementById('trenChart'), {
        type: 'line',
        data: { labels: utama.map(p => p.pendek), datasets: datasets(metric) },
        options: {
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8, color: '#374151' } },
                tooltip: {
                    backgroundColor: '#1f2937', padding: 10,
                    callbacks: {
                        title: items => utama[items[0].dataIndex].label + (utama[items[0].dataIndex].puncak ? '  ★ Puncak' : ''),
                        label: c => ` ${c.dataset.label}: ${metric === 'tiket' ? angka(c.parsed.y) + ' tiket' : rupiah(c.parsed.y)}`,
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#6b7280', precision: 0,
                     callback: v => metric === 'tiket' ? angka(v) : (v >= 1e6 ? 'Rp' + (v / 1e6).toLocaleString('id-ID') + ' jt' : rupiah(v)) } },
                x: { grid: { display: false }, ticks: { color: '#6b7280', maxTicksLimit: 12, autoSkip: true } }
            }
        }
    });

    document.querySelectorAll('.metric').forEach(btn => btn.addEventListener('click', () => {
        metric = btn.dataset.metric;
        document.querySelectorAll('.metric').forEach(b => {
            const on = b === btn;
            b.classList.toggle('bg-gray-800', on); b.classList.toggle('text-white', on); b.classList.toggle('hover:bg-gray-100', !on);
        });
        document.getElementById('chartTitle').textContent = (metric === 'tiket' ? 'Tren Tiket Terjual ' : 'Tren Pendapatan ') + jenisLabel;
        chart.data.datasets = datasets(metric);
        chart.update();
    }));
})();
</script>
@endif
@endpush
