<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Services\RekomendasiWisataService as Rekomendasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Halaman "Rekomendasi Wisata" (modul rekomendasi, Content-Based Filtering).
 */
class WisataController extends Controller
{
    public function __construct(private Rekomendasi $rekomendasi)
    {
    }

    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $peringatan = [];
        $pilih = function (string $key, array $opsi) use ($request, &$peringatan) {
            $v = $request->query($key);
            if ($v === null || $v === '' || $v === 'all') {
                return null;
            }
            if (!array_key_exists($v, $opsi)) {
                $peringatan[] = 'Pilihan "' . e($v) . '" tidak dikenali dan diabaikan.';
                return null;
            }
            return $v;
        };

        $pref = [
            'kategori'    => $pilih('kategori', Rekomendasi::KATEGORI),
            'rating'      => $pilih('rating', Rekomendasi::RATING),
            'harga'       => $pilih('harga', Rekomendasi::HARGA),
            'popularitas' => $pilih('popularitas', Rekomendasi::POPULARITAS),
        ];
        $cari = trim((string) $request->query('cari', ''));

        // Tanpa preferensi → rekomendasi bawaan: rating tertinggi & kunjungan terbanyak bulan ini
        $pakaiDefault = !array_filter($pref);
        $prefDipakai = $pakaiDefault ? Rekomendasi::DEFAULT : $pref;

        $destinasi = $this->rekomendasi->ambilDestinasi($cari ?: null)->each(fn ($w) => $this->gambar($w));

        // Tampilan awal: dua daftar terpisah (rating tertinggi | kunjungan terbanyak bulan ini)
        $populer = null;
        if ($pakaiDefault && $cari === '') {
            $populer = [
                'rating'    => $this->rekomendasi->rekomendasikan($destinasi->map(fn ($w) => clone $w), ['rating' => 'tertinggi']),
                'kunjungan' => $this->rekomendasi->rekomendasikan($destinasi->map(fn ($w) => clone $w), ['popularitas' => 'terbanyak']),
            ];
        }

        $hasil = $this->rekomendasi->rekomendasikan($destinasi, $prefDipakai);

        return view('pengguna.wisata.index', [
            'populer'      => $populer,
            'wisata'       => $hasil,
            'pref'         => $pref,
            'cari'         => $cari,
            'pakaiDefault' => $pakaiDefault,
            'peringatan'   => $peringatan,
            'bulan'        => today()->translatedFormat('F Y'),
        ]);
    }

    /** Halaman detail wisata (hanya wisata yang sudah disetujui admin). */
    public function show(int $id)
    {
        Carbon::setLocale('id');

        $wisata = $this->rekomendasi->ambilDestinasi()->firstWhere('ID_Wisata', $id);
        abort_unless($wisata, 404, 'Wisata tidak ditemukan atau belum disetujui.');

        return view('pengguna.wisata.show', [
            'wisata' => $this->gambar($wisata),
            'bulan'  => today()->translatedFormat('F Y'),
        ]);
    }

    private function gambar(object $w): object
    {
        $w->gambar_url = !empty($w->Gambar_Wisata) && $w->Gambar_Wisata !== 'NULL'
            ? (Str::startsWith($w->Gambar_Wisata, ['http://', 'https://']) ? $w->Gambar_Wisata : asset('storage/wisata/' . $w->Gambar_Wisata))
            : asset('img/w.png');

        return $w;
    }
}
