<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PembayaranController extends Controller
{
    private const BIAYA_LAYANAN = 6000;

    /** Data pemesanan di session yang dibuang setelah pembayaran berhasil. */
    private const SESSION_PEMESANAN = [
        'kategori_id', 'jumlah', 'wisata', 'subtotal_tiket',
        'tanggal_kunjungan', 'voucher', 'metode',
    ];

    /**
     * Hitung rincian harga di server (subtotal, biaya layanan, diskon voucher, total).
     * Dipakai halaman pembayaran dan proses bayar agar angkanya selalu sama
     * dan tidak bergantung pada nilai yang dikirim client.
     */
    private function hitungRincian(object $wisata_data): array
    {
        $kategori_id = Session::get('kategori_id', '');
        $jumlah = (int) Session::get('jumlah', 0);

        $harga = ($kategori_id == '1') ? $wisata_data->Harga_Tiket_Dewasa : $wisata_data->Harga_Tiket_Anak;
        $biaya_layanan = self::BIAYA_LAYANAN;
        // Subtotal dari kategori tiap penumpang (dewasa/anak otomatis dari umur); fallback ke cara lama
        $subtotal = Session::has('subtotal_tiket') ? (int) Session::get('subtotal_tiket') : $jumlah * $harga;

        $kode_voucher = trim((string) Session::get('voucher', ''));
        $voucher_valid = null;
        $diskon = 0;
        $error_voucher = '';

        if ($kode_voucher !== '') {
            $voucher = DB::table('voucher')
                ->where('Kode_Voucher', $kode_voucher)
                ->where('ID_Wisata', $wisata_data->ID_Wisata ?? 0)
                ->whereDate('Tanggal_Berlaku', '<=', now())
                ->whereDate('Tanggal_Kadaluarsa', '>=', now())
                ->first();

            if ($voucher) {
                $voucher_valid = $voucher->Kode_Voucher;
                $diskon = (int) round(($subtotal + $biaya_layanan) * ($voucher->Diskon_Persen / 100));
            } else {
                $error_voucher = 'Kode voucher tidak valid untuk wisata ini atau sudah kadaluarsa.';
            }
        }

        return [
            'jumlah' => $jumlah,
            'subtotal' => $subtotal,
            'biaya_layanan' => $biaya_layanan,
            'voucher_terpilih' => $kode_voucher,
            'voucher_valid' => $voucher_valid,
            'diskon' => $diskon,
            'error_voucher' => $error_voucher,
            'total_setelah_diskon' => max(0, ($subtotal + $biaya_layanan) - $diskon),
        ];
    }

    /** Pemesanan terakhir milik NIK di session (sama seperti yang dibayar di prosesPesanan). */
    private function pemesananTerakhir(string $nik)
    {
        return DB::table('pemesanan')
            ->where('NIK', $nik)
            ->orderBy('ID_Pemesanan', 'desc')
            ->first();
    }

    private function sudahDibayar(int $idPemesanan): bool
    {
        return DB::table('pembayaran')
            ->where('ID_Pemesanan', $idPemesanan)
            ->where('Status', 'Sukses')
            ->exists();
    }

    // Method untuk GET /pembayaran (menampilkan halaman)
    public function pembayaran(Request $request)
    {
        $wisata = Session::get('wisata', '');
        $nik = Session::get('last_nik', '');

        if (empty($wisata) || empty($nik)) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Sesi pemesanan tidak valid. Silakan ulangi pemesanan.');
        }

        // Pesanan yang sudah lunas tidak boleh dibayar lagi
        $pemesanan = $this->pemesananTerakhir($nik);
        if ($pemesanan && $this->sudahDibayar($pemesanan->ID_Pemesanan)) {
            Session::forget(self::SESSION_PEMESANAN);
            return redirect()->route('pengguna.riwayat')
                ->with('error', 'Pesanan ini sudah dibayar.');
        }

        // Ambil data wisata
        $wisata_data = DB::table('wisata')->where('Nama_Wisata', $wisata)->first();

        if (!$wisata_data) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Data wisata tidak ditemukan.');
        }

        $rincian = $this->hitungRincian($wisata_data);

        return view('pengguna.pembayaran.pembayaran', [
            'jumlah' => $rincian['jumlah'],
            'wisata' => $wisata,
            'subtotal' => $rincian['subtotal'],
            'biaya_layanan' => $rincian['biaya_layanan'],
            'voucher_terpilih' => $rincian['voucher_terpilih'],
            'metode_pembayaran' => Session::get('metode', 'GoPay'),
            'diskon' => $rincian['diskon'],
            'error_voucher' => $rincian['error_voucher'],
            'total_setelah_diskon' => $rincian['total_setelah_diskon'],
            'gambar' => $wisata_data->Gambar_Wisata ?? 'default.jpg',
            'wisata_data' => $wisata_data,
        ]);
    }

    // Method untuk POST /pembayaran (update voucher)
    public function updateVoucher(Request $request)
    {
        Session::put('voucher', trim($request->input('voucher', '')));
        Session::put('metode', $request->input('metode', 'GoPay'));

        return redirect()->route('pengguna.pembayaran')
            ->with('success', 'Voucher dan metode pembayaran diperbarui.');
    }

    // Method untuk POST /pembayaran/proses (proses pesanan)
    public function prosesPesanan(Request $request)
    {
        $nik = Session::get('last_nik');
        $namaWisata = Session::get('wisata');

        if (!$nik || !$namaWisata) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Sesi pemesanan tidak valid. Silakan ulangi pemesanan.');
        }

        $pemesanan = $this->pemesananTerakhir($nik);

        if (!$pemesanan) {
            return back()->with('error', 'Data pemesanan tidak ditemukan.');
        }

        $wisata = DB::table('wisata')->where('Nama_Wisata', $namaWisata)->first();

        if (!$wisata) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Data wisata tidak ditemukan.');
        }

        // Diskon & total dihitung ulang di server, bukan dari input client
        $rincian = $this->hitungRincian($wisata);

        DB::beginTransaction();
        try {
            // Kunci baris pemesanan agar dua klik/tab bersamaan tidak sama-sama lolos cek
            DB::table('pemesanan')
                ->where('ID_Pemesanan', $pemesanan->ID_Pemesanan)
                ->lockForUpdate()
                ->first();

            if ($this->sudahDibayar($pemesanan->ID_Pemesanan)) {
                DB::rollBack();
                Session::forget(self::SESSION_PEMESANAN);
                return redirect()->route('pengguna.riwayat')
                    ->with('error', 'Pesanan ini sudah dibayar.');
            }

            $idPembayaran = DB::table('pembayaran')->insertGetId([
                'NIK'               => $nik,
                'Kategori_Tiket'    => $pemesanan->ID_Kategori_Tiket == 1 ? 'Dewasa' : 'Anak',
                'Jumlah_Tiket'      => $rincian['jumlah'],
                'Harga_Tiket'       => $pemesanan->Total_Harga,
                'Total'             => $rincian['total_setelah_diskon'],
                'Voucher'           => $rincian['voucher_valid'] ?? '',
                'Diskon'            => $rincian['diskon'],
                'Metode_Pembayaran' => Session::get('metode', 'GoPay'),
                'Tanggal_Pesan'     => now(),
                'ID_Pemesanan'      => $pemesanan->ID_Pemesanan,
                'ID_Wisata'         => $wisata->ID_Wisata,
                'Status'            => 'Sukses'
            ]);

            $cek = DB::table('riwayat_pemesanan')
                ->where('ID_Pemesanan', $pemesanan->ID_Pemesanan)
                ->exists();

            if (!$cek) {
                DB::table('riwayat_pemesanan')->insert([
                    'NIK'           => $nik,
                    'Tanggal'       => now(),
                    'Status'        => 'Sukses',
                    'ID_Wisata'     => $wisata->ID_Wisata,
                    'ID_Pemesanan'  => $pemesanan->ID_Pemesanan,
                    'Total_Harga'   => $pemesanan->Total_Harga,
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal memproses pembayaran', ['error' => $e->getMessage()]);
            return back()->with('error', 'Pembayaran gagal diproses. Silakan coba lagi.');
        }

        // Data pemesanan dibuang agar halaman Pembayaran tidak bisa dipakai bayar ulang.
        // last_nik & kode_booking tetap disimpan: dipakai Riwayat, E-Tiket, Ulasan, dan halaman sukses.
        Session::forget(self::SESSION_PEMESANAN);
        Session::put('id_pembayaran', $idPembayaran);

        return redirect()->route('pengguna.pembayaran.sukses');
    }

    // Method untuk GET /pembayaran/sukses
    public function sukses()
    {
        $id_pembayaran = Session::get('id_pembayaran');

        if (!$id_pembayaran) {
            return redirect('/pengguna/home');
        }

        return view('pengguna.pembayaran.sukses', compact('id_pembayaran'));
    }
}
