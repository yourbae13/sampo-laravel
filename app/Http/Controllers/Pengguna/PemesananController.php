<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PemesananController extends Controller
{
    // Method untuk halaman pesan_tiket.php
    public function pesanTiket(Request $request)
    {
        $wisata = $request->get('wisata', '');
        $message = "";
        
        $harga_dewasa = 0;
        $harga_anak = 0;
        
        if ($wisata) {
            $harga = DB::table('wisata')
                ->where('Nama_Wisata', $wisata)
                ->select('Harga_Tiket_Dewasa', 'Harga_Tiket_Anak')
                ->first();
                
            if ($harga) {
                $harga_dewasa = $harga->Harga_Tiket_Dewasa;
                $harga_anak = $harga->Harga_Tiket_Anak;
            } else {
                $message = "Data wisata tidak ditemukan.";
            }
        } else {
            $message = "Wisata tidak ditentukan.";
        }
        
        return view('pengguna.pemesanan.pesan_tiket', [
            'wisata' => $wisata,
            'message' => $message,
            'harga_dewasa' => $harga_dewasa,
            'harga_anak' => $harga_anak,
        ]);
    }
    
    // Method untuk proses POST dari pesan_tiket.php
    public function prosesPesanTiket(Request $request)
    {
        [$min, $max] = Pemesanan::batasKunjungan();
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:20',
            'wisata' => 'required|string',
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:' . $min->toDateString(), 'before_or_equal:' . $max->toDateString()],
        ], [
            'jumlah.required'                   => 'Jumlah tiket wajib diisi.',
            'jumlah.integer'                    => 'Jumlah tiket harus berupa angka.',
            'jumlah.min'                        => 'Jumlah tiket minimal 1',
            'jumlah.max'                        => 'Jumlah tiket maksimal 20',
            'wisata.required'                   => 'Wisata belum dipilih.',
            'tanggal_kunjungan.required'        => 'Pilih tanggal kunjungan terlebih dahulu.',
            'tanggal_kunjungan.date'            => 'Format tanggal kunjungan tidak valid.',
            'tanggal_kunjungan.after_or_equal'  => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal kunjungan maksimal ' . Pemesanan::MAKS_HARI_KE_DEPAN . ' hari dari hari ini.',
        ]);

        // Kategori tiket ditentukan otomatis dari umur tiap penumpang saat isi data
        Session::forget(['subtotal_tiket', 'kategori_id']);
        Session::put('jumlah', $request->jumlah);
        Session::put('wisata', $request->wisata);
        Session::put('tanggal_kunjungan', $request->tanggal_kunjungan);
        
        // Redirect ke isi data pemesan
        return redirect()->route('pengguna.pemesanan.isi_data');
    }
    
    // Method untuk halaman isi_data_pemesan.php
    public function isiDataPemesan(Request $request)
    {
        $jumlah = Session::get('jumlah', 1);
        $wisata = Session::get('wisata', null);
        $message = "";

        // Tanggal kunjungan wajib dipilih dulu di halaman pesan tiket
        if (!Session::has('tanggal_kunjungan')) {
            return redirect()->route('pengguna.pemesanan.pesan_tiket', ['wisata' => $wisata])
                ->withErrors(['tanggal_kunjungan' => 'Pilih tanggal kunjungan terlebih dahulu.']);
        }

        $harga_dewasa = 0;
        $harga_anak = 0;

        if ($wisata) {
            $row = DB::table('wisata')
                ->where('Nama_Wisata', $wisata)
                ->select('Harga_Tiket_Dewasa', 'Harga_Tiket_Anak')
                ->first();

            if ($row) {
                $harga_dewasa = $row->Harga_Tiket_Dewasa;
                $harga_anak = $row->Harga_Tiket_Anak;
            } else {
                $message = "Data wisata tidak ditemukan.";
            }
        } else {
            $message = "Wisata belum dipilih.";
        }

        return view('pengguna.pemesanan.isi_data_pemesan', [
            'tanggal_kunjungan' => \Carbon\Carbon::parse(Session::get('tanggal_kunjungan')),
            'jumlah' => $jumlah,
            'wisata' => $wisata,
            'message' => $message,
            'harga_dewasa' => $harga_dewasa,
            'harga_anak' => $harga_anak,
            // Detail pemesan (pemilik akun) + data penumpang 1 bila switch "tambahkan sebagai penumpang" aktif
            'profil' => tap(Auth::guard('web')->user(), fn () => \Carbon\Carbon::setLocale('id')),
        ]);
    }

    // Method untuk proses simpan pemesanan (POST dari isi_data_pemesan.php)
    public function simpanPemesanan(Request $request)
    {
        $jumlah = Session::get('jumlah', 1);
        $wisata = Session::get('wisata', null);
        $message = "";
        $idWisata = DB::table('wisata')
        ->where('Nama_Wisata', $wisata)
        ->value('ID_Wisata');

    if (!$idWisata) {
        return back()->with('message', 'Wisata tidak ditemukan');
    }
        // Ambil harga dari database
        $harga_dewasa = 0;
        $harga_anak = 0;
        
        if ($wisata) {
            $row = DB::table('wisata')
                ->where('Nama_Wisata', $wisata)
                ->select('Harga_Tiket_Dewasa', 'Harga_Tiket_Anak')
                ->first();
                
            if ($row) {
                $harga_dewasa = $row->Harga_Tiket_Dewasa;
                $harga_anak = $row->Harga_Tiket_Anak;
            } else {
                $message = "Data wisata tidak ditemukan.";
            }
        } else {
            $message = "Wisata belum dipilih.";
        }
        
        if (empty($message)) {
            /*
             * Mirip "Add as passenger" di KAI Access:
             * - switch ON  -> penumpang 1 = pemilik akun (data dari profil), penumpang 2 dst. diisi manual
             * - switch OFF -> semua penumpang diisi manual (pemilik akun hanya memesankan)
             * Umur dihitung dari tanggal lahir, kategori tiket otomatis dari umur.
             */
            $profil = Auth::guard('web')->user();
            $sebagaiPenumpang = $request->boolean('sebagai_penumpang');
            $mulaiManual = $sebagaiPenumpang ? 1 : 0;

            $rules = [];
            for ($i = $mulaiManual; $i < $jumlah; $i++) {
                $rules["penumpang.$i.nama"] = ['required', 'string', 'max:100'];
                $rules["penumpang.$i.nik"] = ['required', 'digits:16'];
                $rules["penumpang.$i.tanggal_lahir"] = ['required', 'date', 'before_or_equal:today', 'after:' . today()->subYears(120)->toDateString()];
            }
            $request->validate($rules, [
                'penumpang.*.nama.required'          => 'Nama penumpang wajib diisi.',
                'penumpang.*.nik.required'           => 'NIK penumpang wajib diisi.',
                'penumpang.*.nik.digits'             => 'NIK penumpang harus 16 digit angka.',
                'penumpang.*.tanggal_lahir.required' => 'Tanggal lahir penumpang wajib diisi.',
                'penumpang.*.tanggal_lahir.before_or_equal' => 'Tanggal lahir penumpang tidak boleh melewati hari ini.',
                'penumpang.*.tanggal_lahir.after'    => 'Tanggal lahir penumpang tidak valid.',
            ]);

            $penumpang = [];
            for ($i = 0; $i < $jumlah; $i++) {
                if ($i === 0 && $sebagaiPenumpang) {
                    $penumpang[] = ['nama' => $profil->Nama_Pengguna, 'nik' => $profil->NIK, 'tanggal_lahir' => $profil->Tanggal_Lahir->toDateString()];
                } else {
                    $d = $request->input("penumpang.$i");
                    $penumpang[] = ['nama' => trim($d['nama']), 'nik' => $d['nik'], 'tanggal_lahir' => $d['tanggal_lahir']];
                }
            }

            $niks = array_column($penumpang, 'nik');
            if (count(array_unique($niks)) < count($niks)) {
                return back()->withInput()->withErrors(['nik' => 'NIK setiap penumpang tidak boleh sama.']);
            }

            $tanggal_pesan = date('Y-m-d');
            $tanggal_kunjungan = Session::get('tanggal_kunjungan');
            $kodeBooking = Pemesanan::buatKodeBooking();
            [$minK, $maxK] = Pemesanan::batasKunjungan();
            if (!$tanggal_kunjungan || $tanggal_kunjungan < $minK->toDateString() || $tanggal_kunjungan > $maxK->toDateString()) {
                return redirect()->route('pengguna.pemesanan.pesan_tiket', ['wisata' => $wisata])
                    ->withErrors(['tanggal_kunjungan' => 'Tanggal kunjungan sudah tidak berlaku, silakan pilih ulang.']);
            }
            $subtotal = 0;

            DB::beginTransaction();
            try {
                foreach ($penumpang as $i => $p) {
                    $umur = Pengguna::umurDari($p['tanggal_lahir']);
                    $kategori = Pengguna::kategoriDariUmur($umur);
                    $harga = $kategori === Pengguna::KATEGORI_DEWASA ? $harga_dewasa : $harga_anak;
                    $subtotal += $harga;

                    DB::table('identitas_pengguna')->updateOrInsert(
                        ['NIK' => $p['nik']],
                        ['Nama' => $p['nama'], 'Umur' => $umur, 'Tanggal_Lahir' => $p['tanggal_lahir']]
                    );

                    DB::table('pemesanan')->insert([
                        'Kode_Booking' => $kodeBooking,
                        'NIK' => $p['nik'],
                        'ID_Wisata' => $idWisata,
                        'ID_Kategori_Tiket' => $kategori,
                        'Tanggal_Pemesanan' => $tanggal_pesan,
                        'Tanggal_Kunjungan' => $tanggal_kunjungan,
                        'Jumlah_Tiket' => 1,
                        'Total_Harga' => $harga + 6000,
                    ]);

                    if ($i === 0) {
                        Session::put('last_nik', $p['nik']);
                    }
                }
                DB::commit();

                // Subtotal sebenarnya (campuran dewasa/anak) dipakai di halaman pembayaran
                Session::put('subtotal_tiket', $subtotal);
                Session::put('kode_booking', $kodeBooking);
                Session::put('kategori_id', $penumpang ? Pengguna::kategoriDariUmur(Pengguna::umurDari($penumpang[0]['tanggal_lahir'])) : 1);

                return redirect()->route('pengguna.pembayaran');
            } catch (\Exception $e) {
                DB::rollBack();
                $message = "Gagal memesan tiket: " . $e->getMessage();
            }
        }

        return back()->withInput()->with('message', $message);
    }
}
