<?php
namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use App\Services\AnalisisTrenService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $pengelola = Auth::guard('pengelola')->user();

        $wisataList = Wisata::where('ID_Pengelola', $pengelola->ID_Pengelola)
            ->with('vouchers')
            ->get();
        $ids = $wisataList->pluck('ID_Wisata')->all();

        $status = AnalisisTrenService::STATUS_BERHASIL;
        $ph = implode(',', array_fill(0, count($status), '?'));
        $base = fn () => DB::table('pembayaran')
            ->whereIn('ID_Wisata', $ids ?: [0])
            ->whereRaw("LOWER(TRIM(Status)) IN ($ph)", $status);

        $awalBulan = today()->startOfMonth();
        $bulanIni = $base()->whereBetween('Tanggal_Pesan', [$awalBulan->toDateString(), today()->toDateString()])
            ->selectRaw('COALESCE(SUM(Jumlah_Tiket),0) tiket, COALESCE(SUM(Total),0) pendapatan, COUNT(*) transaksi')->first();

        // Pembanding: bulan lalu sampai tanggal yang sama
        $awalLalu = $awalBulan->copy()->subMonthNoOverflow();
        $akhirLalu = $awalLalu->copy()->addDays(today()->day - 1)->min($awalLalu->copy()->endOfMonth());
        $bulanLalu = $base()->whereBetween('Tanggal_Pesan', [$awalLalu->toDateString(), $akhirLalu->toDateString()])
            ->selectRaw('COALESCE(SUM(Jumlah_Tiket),0) tiket, COALESCE(SUM(Total),0) pendapatan')->first();

        $svc = app(AnalisisTrenService::class);
        $growthTiket = $svc->persenPerubahan((int) $bulanLalu->tiket, (int) $bulanIni->tiket);
        $growthPendapatan = $svc->persenPerubahan((int) $bulanLalu->pendapatan, (int) $bulanIni->pendapatan);

        // Grafik 30 hari terakhir (semua destinasi)
        $mulai = today()->subDays(29);
        $harian = $base()->whereBetween('Tanggal_Pesan', [$mulai->toDateString(), today()->toDateString()])
            ->selectRaw('Tanggal_Pesan tgl, SUM(Jumlah_Tiket) tiket')
            ->groupBy('Tanggal_Pesan')->pluck('tiket', 'tgl');
        $chart = ['labels' => [], 'data' => []];
        for ($d = $mulai->copy(); $d->lte(today()); $d->addDay()) {
            $chart['labels'][] = $d->translatedFormat('d M');
            $chart['data'][] = (int) ($harian[$d->toDateString()] ?? 0);
        }

        // Tiket bulan ini per destinasi
        $perWisata = $base()->whereBetween('Tanggal_Pesan', [$awalBulan->toDateString(), today()->toDateString()])
            ->selectRaw('ID_Wisata, SUM(Jumlah_Tiket) tiket, SUM(Total) pendapatan')
            ->groupBy('ID_Wisata')->get()->keyBy('ID_Wisata');

        return view('pengelola.dashboard', [
            'pengelola'       => $pengelola,
            'wisataList'      => $wisataList,
            'totalCount'      => $wisataList->count(),
            'approvedCount'   => $wisataList->where('status', 'approved')->count(),
            'pendingCount'    => $wisataList->where('status', 'pending')->count(),
            'rejectedCount'   => $wisataList->where('status', 'rejected')->count(),
            'bulanIni'        => $bulanIni,
            'growthTiket'     => $growthTiket,
            'growthPendapatan' => $growthPendapatan,
            'chart'           => $chart,
            'perWisata'       => $perWisata,
        ]);
    }
}
