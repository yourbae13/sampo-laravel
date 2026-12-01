<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PembayaranController extends Controller
{
    // Method untuk GET /pembayaran (menampilkan halaman)
    public function pembayaran(Request $request)
    {
        // Ambil data dari session
        $kategori_id = Session::get('kategori_id', '');
        $jumlah = Session::get('jumlah', 0);
        $wisata = Session::get('wisata', '');
        $nik = Session::get('last_nik', '');

        // Debug: cek session
        \Log::info('Session data di pembayaran:', [
            'kategori_id' => $kategori_id,
            'jumlah' => $jumlah,
            'wisata' => $wisata,
            'nik' => $nik
        ]);

        if (empty($wisata) || empty($nik)) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Sesi pemesanan tidak valid. Silakan ulangi pemesanan.');
        }

        // Ambil data wisata
        $wisata_data = DB::table('wisata')->where('Nama_Wisata', $wisata)->first();

        if (!$wisata_data) {
            return redirect()->route('pengguna.wisata.index')
                ->with('error', 'Data wisata tidak ditemukan.');
        }

        // Hitung harga
        $harga = ($kategori_id == '1') ? $wisata_data->Harga_Tiket_Dewasa : $wisata_data->Harga_Tiket_Anak;
        $biaya_layanan = 6000;
        // Subtotal dari kategori tiap penumpang (dewasa/anak otomatis dari umur); fallback ke cara lama
        $subtotal = Session::has('subtotal_tiket') ? (int) Session::get('subtotal_tiket') : $jumlah * $harga;

        // Ambil voucher dari session
        $voucher_terpilih = Session::get('voucher', '');
        $metode_pembayaran = Session::get('metode', 'GoPay');
        $diskon = 0;
        $error_voucher = '';
        $id_wisata = $wisata_data->ID_Wisata ?? 0;

        // Validasi voucher jika ada
        if ($voucher_terpilih !== '') {
            $voucher = DB::table('voucher')
                ->where('Kode_Voucher', $voucher_terpilih)
                ->where('ID_Wisata', $id_wisata)
                ->whereDate('Tanggal_Berlaku', '<=', now())
                ->whereDate('Tanggal_Kadaluarsa', '>=', now())
                ->first();
                
            if ($voucher) {
                $diskon = ($subtotal + $biaya_layanan) * ($voucher->Diskon_Persen / 100);
            } else {
                $error_voucher = "Kode voucher tidak valid untuk wisata ini atau sudah kadaluarsa.";
            }
        }

        $total_setelah_diskon = max(0, ($subtotal + $biaya_layanan) - $diskon);
        $gambar = $wisata_data->Gambar_Wisata ?? 'default.jpg';

        return view('pengguna.pembayaran.pembayaran', [
            'jumlah' => $jumlah,
            'wisata' => $wisata,
            'subtotal' => $subtotal,
            'biaya_layanan' => $biaya_layanan,
            'voucher_terpilih' => $voucher_terpilih,
            'metode_pembayaran' => $metode_pembayaran,
            'diskon' => $diskon,
            'error_voucher' => $error_voucher,
            'total_setelah_diskon' => $total_setelah_diskon,
            'gambar' => $gambar,
            'wisata_data' => $wisata_data,
        ]);
    }

    // Method untuk POST /pembayaran (update voucher)
    public function updateVoucher(Request $request)
    {
        Session::put('voucher', trim($request->input('voucher', '')));
        Session::put('metode', $request->input('metode', 'GoPay'));
        
        \Log::info('Voucher diperbarui:', [
            'voucher' => $request->input('voucher'),
            'metode' => $request->input('metode')
        ]);
        
        return redirect()->route('pengguna.pembayaran')
            ->with('success', 'Voucher dan metode pembayaran diperbarui.');
    }

    // Method untuk POST /pembayaran/proses (proses pesanan)
    public function prosesPesanan(Request $request)
{
    $nik = Session::get('last_nik');

    if (!$nik) {
        return back()->with('error', 'Sesi tidak valid.');
    }

    // Ambil pemesanan terakhir
    $pemesanan = DB::table('pemesanan')
        ->where('NIK', $nik)
        ->orderBy('ID_Pemesanan', 'desc')
        ->first();

    if (!$pemesanan) {
        return back()->with('error', 'Data pemesanan tidak ditemukan.');
    }

    // Ambil wisata
    $wisata = DB::table('wisata')
        ->where('Nama_Wisata', Session::get('wisata'))
        ->first();

    DB::beginTransaction();
    try {
        $idPembayaran = DB::table('pembayaran')->insertGetId([
            'NIK'               => $nik,
            'Kategori_Tiket'    => $pemesanan->ID_Kategori_Tiket == 1 ? 'Dewasa' : 'Anak',
            'Jumlah_Tiket'      => Session::get('jumlah'),
            'Harga_Tiket'       => $pemesanan->Total_Harga,
            'Total'             => $request->total_bayar,
            'Voucher'           => Session::get('voucher'),
            'Diskon'            => 0,
            'Metode_Pembayaran' => Session::get('metode', 'GoPay'),
            'Tanggal_Pesan'     => now(),
            'ID_Pemesanan'      => $pemesanan->ID_Pemesanan,
            'ID_Wisata'         => $wisata->ID_Wisata ?? null,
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

        Session::put('id_pembayaran', $idPembayaran);

        return redirect()->route('pengguna.pembayaran.sukses');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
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