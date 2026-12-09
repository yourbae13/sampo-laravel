<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\Wisata;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    /**
     * Ulasan hanya boleh diisi H+1 setelah tanggal kunjungan dari pemesanan yang sudah dibayar.
     */
    private function bolehUlas($idWisata): bool
    {
        $niks = array_values(array_filter([session('last_nik'), Auth::guard('web')->user()?->NIK]));
        if (!$niks) {
            return false;
        }

        return \Illuminate\Support\Facades\DB::table('pemesanan as pm')
            ->join('pembayaran as pb', 'pb.ID_Pemesanan', '=', 'pm.ID_Pemesanan')
            ->where('pm.ID_Wisata', $idWisata)
            ->whereIn('pm.NIK', $niks)
            ->where('pb.Status', 'Sukses')
            ->whereRaw('COALESCE(pm.Tanggal_Kunjungan, pm.Tanggal_Pemesanan) <= ?', [today()->subDay()->toDateString()])
            ->exists();
    }

    public function index($id)
    {
        if (!$this->bolehUlas($id)) {
            return redirect()->route('pengguna.riwayat')
                ->with('error', 'Ulasan baru bisa diisi sehari setelah tanggal kunjungan.');
        }

        $wisata = Wisata::findOrFail($id);

        $ulasan = Ulasan::leftJoin('pengguna', 'ulasan.ID_Pengguna', '=', 'pengguna.ID_Pengguna')
            ->where('ID_Wisata', $id)
            ->orderBy('tanggal', 'desc')
            ->get([
                'ulasan.*',
                'pengguna.Nama_Pengguna'
            ]);

        return view('pengguna.ulasan.form', compact('wisata', 'ulasan'));

    }

    public function store(Request $request, $id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Anda harus login untuk mengirim ulasan.');
        }

        if (!$this->bolehUlas($id)) {
            return redirect()->route('pengguna.riwayat')
                ->with('error', 'Ulasan baru bisa diisi sehari setelah tanggal kunjungan.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'video' => 'nullable|mimes:mp4,avi,mov,mpeg'
        ], [
            'rating.required'  => 'Rating wajib diisi',
            'rating.integer'   => 'Rating harus berupa angka 1 sampai 5.',
            'rating.min'       => 'Rating minimal 1.',
            'rating.max'       => 'Rating maksimal 5.',
            'komentar.string'  => 'Komentar harus berupa teks.',
            'foto.uploaded'    => 'Foto gagal diunggah. Pastikan ukuran file tidak terlalu besar.',
            'foto.image'       => 'Foto harus berupa gambar',
            'foto.mimes'       => 'Foto harus berformat JPG, JPEG, PNG, atau GIF.',
            'video.uploaded'   => 'Video gagal diunggah. Pastikan ukuran file tidak terlalu besar.',
            'video.mimes'      => 'Video harus berformat MP4, AVI, MOV, atau MPEG.',
        ]);

        $fotoNama = null;
        if ($request->hasFile('foto')) {
            $fotoNama = uniqid().'_'.$request->foto->getClientOriginalName();
            $request->foto->move(public_path('img'), $fotoNama);
        }

        $videoNama = null;
        if ($request->hasFile('video')) {
            $videoNama = uniqid().'_'.$request->video->getClientOriginalName();
            $request->video->move(public_path('uploads'), $videoNama);
        }

        $wisata = Wisata::findOrFail($id);

        Ulasan::create([
            'ID_Pengguna' => Auth::id(),
            'ID_Wisata'   => $id,
            'nama_wisata' => $wisata->Nama_Wisata,
            'rating'      => $request->rating,
            'komentar'    => $request->komentar,
            'foto'        => $fotoNama,
            'video'       => $videoNama,
            'tanggal'     => date('Y-m-d')
        ]);

        return back()->with('success', 'Ulasan berhasil disimpan!');
    }
    public function show($id)
{
    $wisata = Wisata::findOrFail($id);

    $ulasan = Ulasan::leftJoin('pengguna', 'ulasan.ID_Pengguna', '=', 'pengguna.ID_Pengguna')
        ->where('ulasan.ID_Wisata', $id)
        ->orderBy('ulasan.tanggal', 'desc')
        ->select(
            'ulasan.*',
            'pengguna.Nama_Pengguna'
        )
        ->get();

    return view('pengguna.ulasan.lihat', compact('wisata', 'ulasan'));
}

}
