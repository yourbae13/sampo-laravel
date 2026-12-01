<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Dataset uji modul analisis tren: ±12 bulan transaksi tiket (NFR-01).
 *
 *   php artisan db:seed --class=TransaksiDemoSeeder
 *
 * Semua baris memakai NIK berawalan "DEMO" sehingga mudah dihapus:
 *   DELETE FROM pembayaran WHERE NIK LIKE 'DEMO%';
 *   DELETE FROM pemesanan  WHERE NIK LIKE 'DEMO%';
 */
class TransaksiDemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        // Bersihkan data demo sebelumnya (idempoten)
        DB::table('pembayaran')->where('NIK', 'like', 'DEMO%')->delete();
        DB::table('pemesanan')->where('NIK', 'like', 'DEMO%')->delete();

        $wisataList = DB::table('wisata')->get();
        if ($wisataList->isEmpty()) {
            $this->command?->warn('Tidak ada data wisata. Tambahkan wisata terlebih dahulu.');
            return;
        }

        $akhir = today();
        $mulai = today()->subMonths(12)->startOfMonth();
        $metode = ['GoPay', 'DANA', 'OVO', 'ShopeePay', 'Transfer Bank'];
        $total = 0;

        foreach ($wisataList as $idx => $w) {
            $base = 3 + ($idx % 3) * 2;                 // tiap destinasi beda skala
            $hargaDewasa = (int) ($w->Harga_Tiket_Dewasa ?: 10000);
            $hargaAnak = (int) ($w->Harga_Tiket_Anak ?: 5000);
            $hari = $mulai->diffInDays($akhir) + 1;

            $pemesananRows = [];
            $meta = [];
            for ($d = $mulai->copy(), $i = 0; $d->lte($akhir); $d->addDay(), $i++) {
                $trend = 1 + 0.6 * ($i / $hari);                       // tren naik bertahap
                $weekend = $d->isWeekend() ? 1.8 : 1.0;                // akhir pekan ramai
                $libur = in_array($d->month, [6, 7, 12]) ? 1.4 : 1.0;  // musim libur
                $lambda = $base * $trend * $weekend * $libur;
                $nTrx = max(0, (int) round($lambda / 2 + (mt_rand(-100, 100) / 100) * sqrt($lambda / 2)));

                for ($t = 0; $t < $nTrx; $t++) {
                    $kategori = mt_rand(1, 100) <= 70 ? 1 : 2;
                    $jumlah = mt_rand(1, 4);
                    $harga = $kategori === 1 ? $hargaDewasa : $hargaAnak;
                    $nik = 'DEMO' . str_pad((string) mt_rand(1, 99999999), 12, '0', STR_PAD_LEFT);
                    $pemesananRows[] = [
                        'NIK' => $nik, 'ID_Wisata' => $w->ID_Wisata, 'ID_Kategori_Tiket' => $kategori,
                        'Tanggal_Pemesanan' => $d->toDateString(), 'Jumlah_Tiket' => $jumlah, 'Total_Harga' => $jumlah * $harga,
                    ];
                    // ±8% transaksi tidak berhasil → harus diabaikan oleh analisis
                    $meta[] = ['status' => mt_rand(1, 100) <= 92 ? 'Sukses' : 'pending', 'harga' => $harga, 'kategori' => $kategori];
                }
            }

            foreach (array_chunk(array_keys($pemesananRows), 500) as $keys) {
                DB::transaction(function () use ($keys, $pemesananRows, $meta, $metode, &$total) {
                foreach ($keys as $k) {
                    $p = $pemesananRows[$k];
                    $idPemesanan = DB::table('pemesanan')->insertGetId($p);
                    DB::table('pembayaran')->insert([
                        'NIK'               => $p['NIK'],
                        'Kategori_Tiket'    => $meta[$k]['kategori'] === 1 ? 'Dewasa' : 'Anak',
                        'Jumlah_Tiket'      => $p['Jumlah_Tiket'],
                        'Harga_Tiket'       => $meta[$k]['harga'],
                        'Total'             => $p['Total_Harga'] + 6000, // + biaya layanan
                        'Voucher'           => '',
                        'Diskon'            => 0,
                        'Metode_Pembayaran' => $metode[array_rand($metode)],
                        'Tanggal_Pesan'     => $p['Tanggal_Pemesanan'],
                        'ID_Pemesanan'      => $idPemesanan,
                        'ID_Wisata'         => $p['ID_Wisata'],
                        'Status'            => $meta[$k]['status'],
                    ]);
                    $total++;
                }
                });
            }
        }

        $this->command?->info("Transaksi demo dibuat: {$total} baris untuk {$wisataList->count()} wisata.");
    }
}
