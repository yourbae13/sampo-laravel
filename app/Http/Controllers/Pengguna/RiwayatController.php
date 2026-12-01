<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        // NIK pemesanan terakhir di sesi ini; jika tidak ada, pakai NIK profil
        $nik = session('last_nik') ?: Auth::guard('web')->user()?->NIK;

        if (!$nik) {
            return redirect()->route('pengguna.home');
        }

        $riwayat = DB::table('riwayat_pemesanan as rp')
            ->leftJoin('wisata as w', 'rp.ID_Wisata', '=', 'w.ID_Wisata')
            ->leftJoin('pembayaran as pb', 'rp.ID_Pemesanan', '=', 'pb.ID_Pemesanan')
            ->leftJoin('pemesanan as pm', 'rp.ID_Pemesanan', '=', 'pm.ID_Pemesanan')
            ->where('rp.NIK', $nik)
            ->select(
                'rp.ID_Pemesanan',
                'pm.Kode_Booking',
                'rp.ID_Wisata',
                'rp.Tanggal',
                'rp.Total_Harga',
                'w.Nama_Wisata',
                'pb.Total as Total_Pembayaran',
                'pb.Status',
                // data lama tanpa tanggal kunjungan dianggap berkunjung di tanggal pesan
                DB::raw('COALESCE(pm.Tanggal_Kunjungan, rp.Tanggal) as Tanggal_Kunjungan')
            )
            ->orderBy('rp.Tanggal', 'desc')
            ->get()
            ->each(function ($r) {
                // Tombol ulasan hanya muncul H+1 setelah tanggal kunjungan
                $r->ulasan_dibuka = Pemesanan::ulasanDibukaPada($r->Tanggal_Kunjungan);
                $r->bisa_ulas = $r->Status === 'Sukses' && !empty($r->ID_Wisata) && Pemesanan::bisaDiulas($r->Tanggal_Kunjungan);
            });

        return view('pengguna.riwayat.index', compact('riwayat'));
    }
}
