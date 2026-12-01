<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * E-tiket diterbitkan untuk pemesanan yang pembayarannya berhasil.
 * Satu e-tiket = satu kode booking (berisi semua penumpang dalam pemesanan tersebut).
 */
class ETiketController extends Controller
{
    public function show(string $kode)
    {
        Carbon::setLocale('id');
        $pengguna = Auth::guard('web')->user();

        $penumpang = DB::table('pemesanan as pm')
            ->leftJoin('identitas_pengguna as ip', 'ip.NIK', '=', 'pm.NIK')
            ->where('pm.Kode_Booking', $kode)
            ->orderBy('pm.ID_Pemesanan')
            ->get(['pm.*', 'ip.Nama', 'ip.Tanggal_Lahir']);

        abort_if($penumpang->isEmpty(), 404, 'E-tiket tidak ditemukan.');

        // Hak akses: sama dengan halaman riwayat (NIK pemesanan sesi ini atau NIK profil)
        $niks = array_values(array_filter([session('last_nik'), $pengguna?->NIK]));
        abort_unless($penumpang->whereIn('NIK', $niks)->isNotEmpty(), 403, 'E-tiket ini bukan milik Anda.');

        $pembayaran = DB::table('pembayaran')
            ->whereIn('ID_Pemesanan', $penumpang->pluck('ID_Pemesanan'))
            ->where('Status', 'Sukses')
            ->orderByDesc('ID_Pembayaran')
            ->first();

        if (!$pembayaran) {
            return redirect()->route('pengguna.riwayat')
                ->with('error', 'E-tiket baru terbit setelah pembayaran berhasil.');
        }

        $first = $penumpang->first();
        $wisata = DB::table('wisata')->where('ID_Wisata', $first->ID_Wisata)->first();

        return view('pengguna.etiket.show', [
            'kode'        => $kode,
            'penumpang'   => $penumpang,
            'wisata'      => $wisata,
            'pembayaran'  => $pembayaran,
            'pemesan'     => $pengguna,
            'kunjungan'   => Carbon::parse($first->Tanggal_Kunjungan ?? $first->Tanggal_Pemesanan),
            'dipesan'     => Carbon::parse($first->Tanggal_Pemesanan),
        ]);
    }
}
