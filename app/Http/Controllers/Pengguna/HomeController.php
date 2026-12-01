<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $user = Auth::guard('web')->user();

        // Jumlah kunjungan mendatang (pesanan lunas yang belum dikunjungi) untuk kartu Riwayat
        $niks = array_values(array_filter([session('last_nik'), $user?->NIK]));
        $kunjunganAktif = $niks ? DB::table('riwayat_pemesanan as rp')
            ->join('pemesanan as pm', 'pm.ID_Pemesanan', '=', 'rp.ID_Pemesanan')
            ->join('pembayaran as pb', 'pb.ID_Pemesanan', '=', 'rp.ID_Pemesanan')
            ->whereIn('rp.NIK', $niks)
            ->where('pb.Status', 'Sukses')
            ->whereRaw('COALESCE(pm.Tanggal_Kunjungan, pm.Tanggal_Pemesanan) >= ?', [today()->toDateString()])
            ->count() : 0;

        // Ulasan terbaru tentang WEBSITE Sampo (dari halaman "Ulas Kami"), bukan ulasan wisata
        $ulasan = DB::table('ulasan_website')
            ->orderByDesc('Dibuat_Pada')
            ->limit(3)
            ->get(['Nama', 'Ulasan', 'Dibuat_Pada']);

        // Foto latar hero: public/img/hero.jpg bila ada, jika tidak foto wisata alam yang disetujui
        $hero = file_exists(public_path('img/hero.jpg')) ? asset('img/hero.jpg') : null;
        if (!$hero) {
            $foto = DB::table('wisata')->where('status', 'approved')->whereNotNull('Gambar_Wisata')
                ->orderByRaw("LOWER(Kategori) = 'alam' DESC")->orderByDesc('ID_Wisata')->value('Gambar_Wisata');
            $hero = $foto ? asset('storage/wisata/' . $foto) : null;
        }

        $statistik = [
            'destinasi' => DB::table('wisata')->where('status', 'approved')->count(),
            'kategori'  => DB::table('wisata')->where('status', 'approved')->distinct()->count(DB::raw('LOWER(Kategori)')),
            'ulasan'    => DB::table('ulasan')->count(), // ulasan wisata (statistik hero)
        ];

        return view('pengguna.home', compact('user', 'kunjunganAktif', 'ulasan', 'hero', 'statistik'));
    }
}
