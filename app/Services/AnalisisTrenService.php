<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * AnalisisTrenService
 *
 * Lapisan layanan modul analisis tren kunjungan wisata (subbab 3.3.1).
 * - Mengambil transaksi tiket berstatus berhasil (read-only, NFR-04)
 * - Mengagregasi per hari / minggu / bulan (FR-03)
 * - Menghitung indikator: pertumbuhan, rata-rata bergerak, peringkat, puncak (FR-04, FR-06)
 * - Menyimpan hasil ke tabel agregasi_kunjungan & indikator_tren
 *
 * Tren dihitung berdasarkan tanggal pemesanan (pembayaran.Tanggal_Pesan),
 * bukan tanggal kunjungan (Batasan Masalah 1.4).
 */
class AnalisisTrenService
{
    /** Jendela rata-rata bergerak (jumlah periode). */
    public const MA_WINDOW = 3;

    /** Nilai kolom Status yang dianggap pembayaran berhasil. */
    public const STATUS_BERHASIL = ['sukses', 'berhasil', 'success', 'paid', 'lunas'];

    public const JENIS_PERIODE = ['harian', 'mingguan', 'bulanan'];

    /**
     * Ambil total transaksi, tiket, dan pendapatan per tanggal untuk satu destinasi.
     *
     * @return Collection<string, object> keyed by 'Y-m-d'
     */
    public function ambilTransaksiHarian(int $idWisata, Carbon $mulai, Carbon $akhir): Collection
    {
        $placeholders = implode(',', array_fill(0, count(self::STATUS_BERHASIL), '?'));

        return DB::table('pembayaran')
            ->selectRaw('Tanggal_Pesan AS tanggal,
                         COUNT(*) AS transaksi,
                         COALESCE(SUM(Jumlah_Tiket), 0) AS tiket,
                         COALESCE(SUM(Total), 0) AS pendapatan')
            ->where('ID_Wisata', $idWisata)
            ->whereBetween('Tanggal_Pesan', [$mulai->toDateString(), $akhir->toDateString()])
            ->whereRaw("LOWER(TRIM(Status)) IN ($placeholders)", self::STATUS_BERHASIL)
            ->groupBy('Tanggal_Pesan')
            ->orderBy('Tanggal_Pesan')
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->tanggal)->toDateString());
    }

    /**
     * Kelompokkan data harian ke periode harian/mingguan/bulanan.
     * Periode tanpa transaksi tetap muncul dengan nilai 0 agar garis tren kontinu.
     */
    public function agregasi(Collection $harian, string $jenis, Carbon $mulai, Carbon $akhir): array
    {
        $buckets = [];

        foreach (CarbonPeriod::create($mulai->copy()->startOfDay(), $akhir->copy()->startOfDay()) as $tgl) {
            [$awal, $ujung] = $this->batasPeriode($tgl, $jenis);
            // Potong periode agar tidak keluar dari rentang filter
            $parsial = $awal->lt($mulai) || $ujung->gt($akhir);
            $awal = $awal->lt($mulai) ? $mulai->copy() : $awal;
            $ujung = $ujung->gt($akhir) ? $akhir->copy() : $ujung;
            $key = $awal->toDateString();

            if (!isset($buckets[$key])) {
                $label = $this->labelPeriode($awal, $ujung, $jenis);
                if ($parsial && $jenis === 'bulanan') {
                    $label .= ' (' . $awal->format('j') . '–' . $ujung->translatedFormat('j M') . ')';
                }
                $buckets[$key] = [
                    'mulai'      => $awal->toDateString(),
                    'akhir'      => $ujung->toDateString(),
                    'label'      => $label,
                    'parsial'    => $parsial && $jenis !== 'harian',
                    'label_pendek' => $this->labelPendek($awal, $jenis),
                    'transaksi'  => 0,
                    'tiket'      => 0,
                    'pendapatan' => 0,
                ];
            }

            $row = $harian->get($tgl->toDateString());
            if ($row) {
                $buckets[$key]['transaksi']  += (int) $row->transaksi;
                $buckets[$key]['tiket']      += (int) $row->tiket;
                $buckets[$key]['pendapatan'] += (int) $row->pendapatan;
            }
        }

        return array_values($buckets);
    }

    /**
     * Tambahkan indikator tren pada setiap periode:
     * pertumbuhan (%), rata-rata bergerak, peringkat, dan penanda periode puncak.
     */
    public function hitungIndikator(array $periode): array
    {
        $n = count($periode);

        for ($i = 0; $i < $n; $i++) {
            $prev = $i > 0 ? $periode[$i - 1] : null;

            $periode[$i]['pertumbuhan'] = $prev
                ? $this->persenPerubahan($prev['tiket'], $periode[$i]['tiket'])
                : null;
            $periode[$i]['pertumbuhan_pendapatan'] = $prev
                ? $this->persenPerubahan($prev['pendapatan'], $periode[$i]['pendapatan'])
                : null;

            // Rata-rata bergerak sederhana (SMA) jumlah tiket
            $window = array_slice($periode, max(0, $i - self::MA_WINDOW + 1), min(self::MA_WINDOW, $i + 1));
            $periode[$i]['rata_bergerak'] = round(array_sum(array_column($window, 'tiket')) / count($window), 2);
        }

        // Peringkat berdasarkan jumlah tiket (competition ranking: 1,2,2,4)
        $tiket = array_column($periode, 'tiket');
        foreach ($periode as $i => $p) {
            $lebihBesar = count(array_filter($tiket, fn ($t) => $t > $p['tiket']));
            $periode[$i]['peringkat'] = $lebihBesar + 1;
            $periode[$i]['puncak'] = $periode[$i]['peringkat'] === 1 && $p['tiket'] > 0;
        }

        return $periode;
    }

    /**
     * Ringkasan untuk kartu indikator dashboard.
     */
    public function ringkasan(array $periode, Collection $harian, array $sebelumnya): array
    {
        $totalTiket = array_sum(array_column($periode, 'tiket'));
        $totalPendapatan = array_sum(array_column($periode, 'pendapatan'));
        $totalTransaksi = array_sum(array_column($periode, 'transaksi'));

        $puncak = collect($periode)->where('puncak', true)->first();
        $aktif = collect($periode)->filter(fn ($p) => $p['tiket'] > 0);
        // Periode terpotong (belum lengkap) tidak dihitung sebagai "terendah" agar tidak menyesatkan
        $lengkap = $aktif->reject(fn ($p) => $p['parsial'] ?? false);
        $terendah = ($lengkap->isNotEmpty() ? $lengkap : $aktif)->sortBy('tiket')->first();
        // Tanggal dengan pembelian tiket tertinggi (Rumusan Masalah 1)
        $tanggalTertinggi = $harian->sortByDesc('tiket')->first();

        // Arah tren: bandingkan rata-rata paruh awal vs paruh akhir rentang
        $arah = 'stabil';
        if (count($periode) >= 2) {
            $half = intdiv(count($periode), 2);
            $awal = array_sum(array_column(array_slice($periode, 0, $half), 'tiket')) / max(1, $half);
            $akhirArr = array_slice($periode, -$half);
            $akhir = array_sum(array_column($akhirArr, 'tiket')) / max(1, count($akhirArr));
            $selisih = $this->persenPerubahan($awal, $akhir);
            if ($selisih !== null && $selisih > 5) $arah = 'naik';
            elseif ($selisih !== null && $selisih < -5) $arah = 'turun';
            elseif ($selisih === null && $akhir > 0) $arah = 'naik';
        }

        return [
            'total_tiket'      => $totalTiket,
            'total_pendapatan' => $totalPendapatan,
            'total_transaksi'  => $totalTransaksi,
            'rata_tiket'       => count($periode) ? round($totalTiket / count($periode), 1) : 0,
            'puncak'           => $puncak,
            'terendah'         => $terendah,
            'tanggal_tertinggi' => $tanggalTertinggi ? [
                'tanggal' => Carbon::parse($tanggalTertinggi->tanggal),
                'tiket'   => (int) $tanggalTertinggi->tiket,
                'pendapatan' => (int) $tanggalTertinggi->pendapatan,
            ] : null,
            'periode_aktif'    => $aktif->count(),
            'arah'             => $arah,
            // Perbandingan dengan rentang sebelumnya yang panjangnya sama
            'sebelumnya'       => $sebelumnya,
            'perubahan_tiket'  => $this->persenPerubahan($sebelumnya['tiket'], $totalTiket),
            'perubahan_pendapatan' => $this->persenPerubahan($sebelumnya['pendapatan'], $totalPendapatan),
        ];
    }

    /**
     * Total tiket & pendapatan untuk rentang sebelumnya dengan panjang yang sama.
     */
    public function totalRentangSebelumnya(int $idWisata, Carbon $mulai, Carbon $akhir): array
    {
        $hari = $mulai->diffInDays($akhir) + 1;
        $prevAkhir = $mulai->copy()->subDay();
        $prevMulai = $prevAkhir->copy()->subDays($hari - 1);
        $harian = $this->ambilTransaksiHarian($idWisata, $prevMulai, $prevAkhir);

        return [
            'mulai'      => $prevMulai,
            'akhir'      => $prevAkhir,
            'tiket'      => (int) $harian->sum('tiket'),
            'pendapatan' => (int) $harian->sum('pendapatan'),
        ];
    }

    /**
     * Proses lengkap UC-03: ambil → agregasi → indikator → simpan → ringkasan.
     */
    public function analisis(int $idWisata, string $jenis, Carbon $mulai, Carbon $akhir, bool $simpan = true): array
    {
        $harian = $this->ambilTransaksiHarian($idWisata, $mulai, $akhir);
        $periode = $this->hitungIndikator($this->agregasi($harian, $jenis, $mulai, $akhir));

        if ($simpan) {
            $this->simpan($idWisata, $jenis, $periode);
        }

        return [
            'periode'   => $periode,
            'ringkasan' => $this->ringkasan($periode, $harian, $this->totalRentangSebelumnya($idWisata, $mulai, $akhir)),
            'kosong'    => $harian->isEmpty(),
        ];
    }

    /**
     * Simpan hasil agregasi & indikator (tabel agregasi_kunjungan & indikator_tren).
     * Hanya menulis ke tabel analisis — tabel transaksi tidak pernah diubah.
     */
    public function simpan(int $idWisata, string $jenis, array $periode): void
    {
        if (empty($periode)) return;

        $now = now();

        DB::transaction(function () use ($idWisata, $jenis, $periode, $now) {
            $starts = array_column($periode, 'mulai');

            // indikator_tren ikut terhapus (ON DELETE CASCADE)
            DB::table('agregasi_kunjungan')
                ->where('ID_Wisata', $idWisata)
                ->where('Jenis_Periode', $jenis)
                ->whereIn('Tanggal_Mulai', $starts)
                ->delete();

            foreach (array_chunk($periode, 200) as $chunk) {
                DB::table('agregasi_kunjungan')->insert(array_map(fn ($p) => [
                    'Jenis_Periode'    => $jenis,
                    'Tanggal_Mulai'    => $p['mulai'],
                    'Tanggal_Akhir'    => $p['akhir'],
                    'Jumlah_Transaksi' => $p['transaksi'],
                    'Jumlah_Tiket'     => $p['tiket'],
                    'Total_Pendapatan' => $p['pendapatan'],
                    'Dihitung_Pada'    => $now,
                    'ID_Wisata'        => $idWisata,
                ], $chunk));
            }

            $ids = DB::table('agregasi_kunjungan')
                ->where('ID_Wisata', $idWisata)
                ->where('Jenis_Periode', $jenis)
                ->whereIn('Tanggal_Mulai', $starts)
                ->pluck('ID_Agregasi', 'Tanggal_Mulai');

            $rows = [];
            foreach ($periode as $p) {
                $idAgregasi = $ids[$p['mulai']] ?? null;
                if (!$idAgregasi) continue;
                $rows[] = [
                    'Pertumbuhan_Persen' => $p['pertumbuhan'] === null ? null : max(-99999.99, min(99999.99, $p['pertumbuhan'])),
                    'Rata_Rata_Bergerak' => $p['rata_bergerak'],
                    'Peringkat'          => $p['peringkat'],
                    'Periode_Puncak'     => $p['puncak'] ? 1 : 0,
                    'ID_Agregasi'        => $idAgregasi,
                ];
            }
            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table('indikator_tren')->insert($chunk);
            }
        });
    }

    // ----------------------------------------------------------------- helpers

    public function persenPerubahan(float|int $lama, float|int $baru): ?float
    {
        if ($lama == 0) {
            return null; // tidak terdefinisi bila periode sebelumnya 0
        }
        return round(($baru - $lama) / $lama * 100, 2);
    }

    private function batasPeriode(Carbon $tgl, string $jenis): array
    {
        return match ($jenis) {
            'mingguan' => [$tgl->copy()->startOfWeek(Carbon::MONDAY)->startOfDay(), $tgl->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay()],
            'bulanan'  => [$tgl->copy()->startOfMonth(), $tgl->copy()->endOfMonth()->startOfDay()],
            default    => [$tgl->copy()->startOfDay(), $tgl->copy()->startOfDay()],
        };
    }

    private function labelPeriode(Carbon $awal, Carbon $ujung, string $jenis): string
    {
        return match ($jenis) {
            'mingguan' => $awal->translatedFormat('d M') . ' – ' . $ujung->translatedFormat('d M Y'),
            'bulanan'  => $awal->translatedFormat('F Y'),
            default    => $awal->translatedFormat('D, d M Y'),
        };
    }

    private function labelPendek(Carbon $awal, string $jenis): string
    {
        return match ($jenis) {
            'mingguan' => $awal->translatedFormat('d M'),
            'bulanan'  => $awal->translatedFormat('M Y'),
            default    => $awal->translatedFormat('d M'),
        };
    }
}
