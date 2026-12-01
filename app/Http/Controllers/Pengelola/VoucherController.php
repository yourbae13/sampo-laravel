<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function create($idWisata)
    {
        $wisata = $this->wisataMilikSendiri($idWisata);

        return view('pengelola.voucher.form', ['wisata' => $wisata, 'voucher' => new Voucher()]);
    }

    public function store(Request $request, $idWisata)
    {
        $wisata = $this->wisataMilikSendiri($idWisata);
        $data = $this->validasi($request);

        Voucher::create($data + ['ID_Wisata' => $wisata->ID_Wisata]);

        return redirect()->route('pengelola.wisata.index')
            ->with('success', "Voucher {$data['Kode_Voucher']} berhasil ditambahkan untuk {$wisata->Nama_Wisata}.");
    }

    public function edit($id)
    {
        $voucher = $this->voucherMilikSendiri($id);

        return view('pengelola.voucher.form', ['wisata' => $voucher->wisata, 'voucher' => $voucher]);
    }

    public function update(Request $request, $id)
    {
        $voucher = $this->voucherMilikSendiri($id);
        $voucher->update($this->validasi($request, $voucher->ID_Voucher));

        return redirect()->route('pengelola.wisata.index')
            ->with('success', "Voucher {$voucher->Kode_Voucher} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $voucher = $this->voucherMilikSendiri($id);
        $kode = $voucher->Kode_Voucher;
        $voucher->delete();

        return redirect()->route('pengelola.wisata.index')
            ->with('success', "Voucher {$kode} berhasil dihapus.");
    }

    // ------------------------------------------------------------------

    private function validasi(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['Kode_Voucher' => strtoupper(trim((string) $request->input('Kode_Voucher')))]);

        return $request->validate([
            'Kode_Voucher'       => ['required', 'alpha_dash', 'max:50',
                                     Rule::unique('voucher', 'Kode_Voucher')->ignore($ignoreId, 'ID_Voucher')],
            'Diskon_Persen'      => ['required', 'integer', 'min:1', 'max:100'],
            'Tanggal_Berlaku'    => ['required', 'date'],
            'Tanggal_Kadaluarsa' => ['required', 'date', 'after_or_equal:Tanggal_Berlaku'],
        ], [
            'Kode_Voucher.required'  => 'Kode voucher wajib diisi.',
            'Kode_Voucher.alpha_dash' => 'Kode voucher hanya boleh huruf, angka, tanda - dan _ (tanpa spasi).',
            'Kode_Voucher.unique'    => 'Kode voucher sudah dipakai, gunakan kode lain.',
            'Diskon_Persen.required' => 'Besar diskon wajib diisi.',
            'Diskon_Persen.min'      => 'Diskon minimal 1%.',
            'Diskon_Persen.max'      => 'Diskon maksimal 100%.',
            'Tanggal_Berlaku.required'    => 'Tanggal mulai berlaku wajib diisi.',
            'Tanggal_Kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.',
            'Tanggal_Kadaluarsa.after_or_equal' => 'Tanggal kadaluarsa tidak boleh sebelum tanggal mulai berlaku.',
        ]);
    }

    private function wisataMilikSendiri($idWisata): Wisata
    {
        $wisata = Wisata::findOrFail($idWisata);
        abort_if($wisata->ID_Pengelola != Auth::guard('pengelola')->id(), 403, 'Unauthorized action.');

        return $wisata;
    }

    private function voucherMilikSendiri($id): Voucher
    {
        $voucher = Voucher::with('wisata')->findOrFail($id);
        abort_if(!$voucher->wisata || $voucher->wisata->ID_Pengelola != Auth::guard('pengelola')->id(), 403, 'Unauthorized action.');

        return $voucher;
    }
}
