<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Rekomendasi destinasi wisata dengan Content-Based Filtering.
 *
 * 1. Profil item  : setiap destinasi diubah menjadi vektor fitur bernilai 0..1
 *                   (kategori one-hot, rating, harga, jumlah kunjungan bulan ini).
 * 2. Profil user  : preferensi yang dipilih pengguna (jenis wisata, rating, harga,
 *                   popularitas) menjadi vektor target P.
 * 3. Skor         : kecocokan = (I · P) / (P · P)  → rata-rata kecocokan pada kriteria
 *                   yang dipilih, 0 = tidak cocok, 1 = paling cocok.
 *                   (Cosine similarity murni tidak dipakai karena bila hanya satu kriteria
 *                   angka dipilih, semua destinasi akan bernilai 1 — tidak bisa diurutkan.)
 * 4. Peringkat    : urut skor tertinggi; seri dipecah rating lalu kunjungan.
 */
class RekomendasiWisataService
{
    public const KATEGORI = [
        'alam' => 'Wisata Alam', 'budaya' => 'Wisata Budaya', 'sejarah' => 'Wisata Sejarah',
        'religi' => 'Wisata Religi', 'kuliner' => 'Wisata Kuliner', 'edukasi' => 'Wisata Edukasi',
        'belanja' => 'Wisata Belanja', 'hiburan' => 'Wisata Hiburan', 'petualangan' => 'Wisata Petualangan',
    ];
    public const RATING = ['tertinggi' => 'Rating tertinggi', 'terendah' => 'Rating terendah'];
    public const HARGA = ['terendah' => 'Harga terendah', 'tertinggi' => 'Harga tertinggi'];
    public const POPULARITAS = ['terbanyak' => 'Kunjungan terbanyak'];

    /** Preferensi bawaan saat pertama dibuka: rating tertinggi & kunjungan terbanyak bulan ini. */
    public const DEFAULT = ['kategori' => null, 'rating' => 'tertinggi', 'harga' => null, 'popularitas' => 'terbanyak'];

    /**
     * Ambil fitur destinasi (hanya yang sudah disetujui admin).
     */
    public function ambilDestinasi(?string $cari = null): Collection
    {
        $awal = today()->startOfMonth()->toDateString();
        $akhir = today()->endOfMonth()->toDateString();
        $ph = implode(',', array_fill(0, count(AnalisisTrenService::STATUS_BERHASIL), '?'));

        // Jumlah tiket (kunjungan) bulan ini dari pembayaran berhasil, berdasarkan tanggal kunjungan
        $kunjungan = DB::table('pembayaran as pb')
            ->join('pemesanan as pm', 'pm.ID_Pemesanan', '=', 'pb.ID_Pemesanan')
            ->whereRaw("LOWER(TRIM(pb.Status)) IN ($ph)", AnalisisTrenService::STATUS_BERHASIL)
            ->whereRaw('COALESCE(pm.Tanggal_Kunjungan, pm.Tanggal_Pemesanan) BETWEEN ? AND ?', [$awal, $akhir])
            ->groupBy('pb.ID_Wisata')
            ->selectRaw('pb.ID_Wisata, SUM(pb.Jumlah_Tiket) as kunjungan');

        $rating = DB::table('ulasan')
            ->whereNotNull('ID_Wisata')
            ->groupBy('ID_Wisata')
            ->selectRaw('ID_Wisata, AVG(rating) as rating, COUNT(*) as jumlah_ulasan');

        return DB::table('wisata as w')
            ->leftJoinSub($kunjungan, 'k', 'k.ID_Wisata', '=', 'w.ID_Wisata')
            ->leftJoinSub($rating, 'r', 'r.ID_Wisata', '=', 'w.ID_Wisata')
            ->where('w.status', 'approved')
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q
                ->where('w.Nama_Wisata', 'like', '%' . $cari . '%')
                ->orWhere('w.Deskripsi', 'like', '%' . $cari . '%')))
            ->get([
                'w.*',
                DB::raw('COALESCE(k.kunjungan, 0) as kunjungan'),
                DB::raw('r.rating as rating'),
                DB::raw('COALESCE(r.jumlah_ulasan, 0) as jumlah_ulasan'),
            ]);
    }

    /**
     * Hitung skor kecocokan tiap destinasi terhadap preferensi lalu urutkan.
     *
     * @param array{kategori:?string,rating:?string,harga:?string,popularitas:?string} $pref
     */
    public function rekomendasikan(Collection $destinasi, array $pref): Collection
    {
        if ($destinasi->isEmpty()) {
            return $destinasi;
        }

        // Normalisasi fitur angka ke 0..1
        $hargaMin = $destinasi->min('Harga_Tiket_Dewasa');
        $hargaMax = $destinasi->max('Harga_Tiket_Dewasa');
        $kunjMax = max(1, (int) $destinasi->max('kunjungan'));

        return $destinasi->map(function ($d) use ($pref, $hargaMin, $hargaMax, $kunjMax) {
            $ratingNorm = $d->rating !== null ? ((float) $d->rating) / 5 : 0.0;
            $hargaNorm = $hargaMax > $hargaMin ? ($d->Harga_Tiket_Dewasa - $hargaMin) / ($hargaMax - $hargaMin) : 0.5;
            $kunjNorm = $d->kunjungan / $kunjMax;

            [$item, $target] = $this->vektor($d, $pref, $ratingNorm, $hargaNorm, $kunjNorm);
            $d->skor = $this->kecocokan($item, $target);
            $d->alasan = $this->alasan($d, $pref);

            return $d;
        })->sort(function ($a, $b) {
            return [$b->skor, (float) $b->rating, $b->kunjungan] <=> [$a->skor, (float) $a->rating, $a->kunjungan];
        })->values();
    }

    /**
     * Bentuk vektor item I dan vektor target P hanya dari kriteria yang dipilih pengguna.
     * Arah kriteria "terendah" dibalik (1 - nilai) sehingga target selalu 1.
     */
    public function vektor(object $d, array $pref, float $ratingNorm, float $hargaNorm, float $kunjNorm): array
    {
        $item = [];
        $target = [];

        if (!empty($pref['kategori'])) {
            foreach (array_keys(self::KATEGORI) as $k) {
                $item["kat_$k"] = strtolower((string) $d->Kategori) === $k ? 1.0 : 0.0;
                $target["kat_$k"] = $pref['kategori'] === $k ? 1.0 : 0.0;
            }
        }
        if (!empty($pref['rating'])) {
            $item['rating'] = $pref['rating'] === 'terendah' ? 1 - $ratingNorm : $ratingNorm;
            $target['rating'] = 1.0;
        }
        if (!empty($pref['harga'])) {
            $item['harga'] = $pref['harga'] === 'terendah' ? 1 - $hargaNorm : $hargaNorm;
            $target['harga'] = 1.0;
        }
        if (!empty($pref['popularitas'])) {
            $item['kunjungan'] = $kunjNorm;
            $target['kunjungan'] = 1.0;
        }

        return [$item, $target];
    }

    /** Skor = (I · P) / (P · P), dibatasi 0..1. */
    public function kecocokan(array $item, array $target): float
    {
        $dot = 0.0;
        $pp = 0.0;
        foreach ($target as $k => $p) {
            $dot += ($item[$k] ?? 0) * $p;
            $pp += $p * $p;
        }

        return $pp > 0 ? round(max(0, min(1, $dot / $pp)), 4) : 0.0;
    }

    private function alasan(object $d, array $pref): array
    {
        $out = [];
        if (!empty($pref['kategori'])) {
            $out[] = strtolower((string) $d->Kategori) === $pref['kategori']
                ? ['ok' => true, 'teks' => self::KATEGORI[$pref['kategori']]]
                : ['ok' => false, 'teks' => 'Beda jenis wisata'];
        }
        return $out;
    }
}
