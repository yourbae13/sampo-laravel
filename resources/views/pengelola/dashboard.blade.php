@extends('layouts.pengelola')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@php
    $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
    $badge = function ($g) {
        if ($g === null) return '<span class="text-gray-400 text-sm">— vs bulan lalu</span>';
        $up = $g >= 0;
        return '<span class="text-sm font-medium ' . ($up ? 'text-green-600' : 'text-red-600') . '">'
            . '<i class="fas fa-arrow-' . ($up ? 'up' : 'down') . ' mr-1"></i>'
            . number_format(abs($g), 1, ',', '.') . '% vs bulan lalu</span>';
    };
@endphp

@section('content')
    <!-- Statistik Wisata -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total Wisata</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalCount }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg"><i class="fas fa-map-marked-alt text-blue-500 text-2xl"></i></div>
            </div>
            <div class="mt-4"><a href="{{ route('pengelola.wisata.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat semua →</a></div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Wisata Disetujui</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $approvedCount }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-lg"><i class="fas fa-check-circle text-green-500 text-2xl"></i></div>
            </div>
            <div class="mt-4 text-sm text-gray-500">Tampil untuk wisatawan</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Validasi</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $pendingCount }}</h3>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg"><i class="fas fa-clock text-yellow-500 text-2xl"></i></div>
            </div>
            <div class="mt-4 text-sm text-gray-500">Sedang ditinjau admin</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Wisata Ditolak</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $rejectedCount }}</h3>
                </div>
                <div class="bg-red-100 p-3 rounded-lg"><i class="fas fa-times-circle text-red-500 text-2xl"></i></div>
            </div>
            <div class="mt-4 text-sm text-gray-500">Perlu diperbaiki</div>
        </div>
    </div>

    <!-- Penjualan bulan ini + grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <p class="text-gray-500 text-sm">Tiket Terjual Bulan Ini</p>
                    <div class="bg-indigo-100 p-2 rounded-lg"><i class="fas fa-ticket-alt text-indigo-500"></i></div>
                </div>
                <h3 class="text-3xl font-bold mt-2">{{ number_format($bulanIni->tiket, 0, ',', '.') }}</h3>
                <div class="mt-2">{!! $badge($growthTiket) !!}</div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between">
                    <p class="text-gray-500 text-sm">Pendapatan Bulan Ini</p>
                    <div class="bg-emerald-100 p-2 rounded-lg"><i class="fas fa-wallet text-emerald-500"></i></div>
                </div>
                <h3 class="text-3xl font-bold mt-2">{{ $rp($bulanIni->pendapatan) }}</h3>
                <div class="mt-2">{!! $badge($growthPendapatan) !!}</div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Tiket Terjual 30 Hari Terakhir</h3>
                    <p class="text-sm text-gray-500">Semua destinasi, transaksi berstatus berhasil</p>
                </div>
                <a href="{{ route('pengelola.analisis.index') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm whitespace-nowrap">
                    Analisis lengkap →
                </a>
            </div>
            <div class="h-64"><canvas id="miniChart"></canvas></div>
        </div>
    </div>

    <!-- Tabel wisata -->
    <div class="mt-8 bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Wisata Kamu</h3>
            <a href="{{ route('pengelola.wisata.create') }}" class="bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg">
                <i class="fas fa-plus mr-1"></i> Tambah Wisata
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Wisata</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tiket Bulan Ini</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan Bulan Ini</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @forelse ($wisataList as $wisata)
                    @php $pw = $perWisata->get($wisata->ID_Wisata); @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="{{ $wisata->gambar_url }}" class="h-10 w-10 rounded-lg object-cover mr-3" alt=""
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/40?text=W';">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $wisata->Nama_Wisata }}</div>
                                    <div class="text-sm text-gray-500 capitalize">{{ $wisata->Kategori }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @include('pengelola.partials.status', ['wisata' => $wisata])
                        </td>
                        <td class="px-6 py-4 text-right font-medium">{{ number_format($pw->tiket ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-gray-700">{{ $rp($pw->pendapatan ?? 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('pengelola.analisis.index', ['id_wisata' => $wisata->ID_Wisata]) }}" class="text-blue-600 hover:text-blue-900 font-medium mr-3">
                                <i class="fas fa-chart-line mr-1"></i>Tren
                            </a>
                            <a href="{{ route('pengelola.wisata.edit', $wisata->ID_Wisata) }}" class="text-gray-600 hover:text-gray-900 font-medium">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Belum ada wisata. <a href="{{ route('pengelola.wisata.create') }}" class="text-blue-600">Tambahkan wisata pertama kamu</a>.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('miniChart'), {
    type: 'line',
    data: {
        labels: @json($chart['labels']),
        datasets: [{
            label: 'Tiket terjual',
            data: @json($chart['data']),
            borderColor: '#1f2937',
            backgroundColor: 'rgba(31,41,55,0.08)',
            fill: true, tension: 0.3, pointRadius: 2, borderWidth: 2,
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        interaction: { mode: 'index', intersect: false },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } }
        }
    }
});
</script>
@endpush
