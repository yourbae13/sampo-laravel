<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use App\Services\AnalisisTrenService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * UC-02 Memilih Filter Analisis, UC-03 Melihat Dashboard Analisis Tren,
 * UC-04 Membandingkan Destinasi.
 */
class AnalisisTrenController extends Controller
{
    public function __construct(private AnalisisTrenService $service)
    {
    }

    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $idPengelola = Auth::guard('pengelola')->id();

        // UC-02 langkah 1: daftar destinasi milik pengelola (FR-07)
        $wisataList = Wisata::where('ID_Pengelola', $idPengelola)
            ->orderBy('Nama_Wisata')
            ->get(['ID_Wisata', 'Nama_Wisata', 'status', 'Kategori']);

        $base = ['wisataList' => $wisataList, 'errorsFilter' => [], 'hasil' => null, 'banding' => null];

        if ($wisataList->isEmpty()) {
            return view('pengelola.analisis.index', $base + ['filter' => null]);
        }

        // ---- Filter (default: 30 hari terakhir, harian)
        $jenis = in_array($request->query('periode'), AnalisisTrenService::JENIS_PERIODE, true)
            ? $request->query('periode')
            : 'harian';

        $errors = [];
        try {
            $akhir = $request->filled('sampai') ? Carbon::parse($request->query('sampai'))->startOfDay() : today();
            $mulai = $request->filled('dari') ? Carbon::parse($request->query('dari'))->startOfDay() : $akhir->copy()->subDays(29);
        } catch (\Throwable $e) {
            $errors[] = 'Format tanggal tidak valid.';
            $akhir = today();
            $mulai = $akhir->copy()->subDays(29);
        }

        if ($mulai->gt($akhir)) {
            $errors[] = 'Rentang tanggal tidak valid: tanggal mulai lebih besar dari tanggal akhir.';
        } elseif ($mulai->diffInDays($akhir) > 366 * 3) {
            $errors[] = 'Rentang tanggal maksimal 3 tahun.';
        }

        $idWisata = (int) $request->query('id_wisata', $wisataList->first()->ID_Wisata);
        $wisata = $wisataList->firstWhere('ID_Wisata', $idWisata);
        if (!$wisata) {
            // Hak akses: destinasi bukan milik pengelola
            abort(403, 'Anda tidak memiliki akses ke destinasi ini.');
        }

        $idBanding = $request->filled('pembanding') ? (int) $request->query('pembanding') : null;
        $wisataBanding = null;
        $pesanBanding = null;
        if ($idBanding) {
            $wisataBanding = $wisataList->firstWhere('ID_Wisata', $idBanding);
            if (!$wisataBanding) {
                $pesanBanding = 'Akses ditolak: destinasi pembanding bukan milik Anda.';
            } elseif ($idBanding === $idWisata) {
                $pesanBanding = 'Pilih destinasi pembanding yang berbeda dari destinasi utama.';
                $wisataBanding = null;
            }
        }

        $filter = [
            'id_wisata'  => $idWisata,
            'periode'    => $jenis,
            'dari'       => $mulai->toDateString(),
            'sampai'     => $akhir->toDateString(),
            'pembanding' => $idBanding,
        ];

        if ($errors) {
            return view('pengelola.analisis.index', array_merge($base, [
                'filter' => $filter, 'wisata' => $wisata, 'errorsFilter' => $errors,
            ]));
        }

        // ---- UC-03: agregasi + indikator + simpan
        $t0 = microtime(true);
        $hasil = $this->service->analisis($idWisata, $jenis, $mulai, $akhir);

        // ---- UC-04: pembanding
        $banding = null;
        if ($wisataBanding) {
            $banding = $this->service->analisis($wisataBanding->ID_Wisata, $jenis, $mulai, $akhir);
            if ($banding['kosong']) {
                $pesanBanding = 'Data pembanding tidak tersedia pada periode terpilih.';
            }
        }
        $durasi = round((microtime(true) - $t0) * 1000);

        return view('pengelola.analisis.index', array_merge($base, compact(
            'filter', 'wisata', 'hasil', 'banding', 'wisataBanding', 'pesanBanding', 'durasi', 'mulai', 'akhir', 'jenis'
        )));
    }
}
