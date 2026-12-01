@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        <!-- Header + Back Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Riwayat Pemesanan</h4>
                <small class="text-muted">
                    NIK: {{ session('nik') }}
                </small>
            </div>

            <div>
                <a href="/pemesanan" class="btn btn-outline-primary">
                    ← Kembali ke Pemesanan
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Wisata</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td>{{ $d->Nama_Wisata ?? '-' }}</td>
                            <td>{{ $d->Tanggal }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $d->Status }}
                                </span>
                            </td>
                            <td>
                                Rp {{ number_format($d->Total_Harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada riwayat pemesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
