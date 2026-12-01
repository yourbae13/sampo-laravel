<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        return view('pengguna.profil.index', ['user' => Auth::guard('web')->user()]);
    }

    public function update(Request $request)
    {
        /** @var Pengguna $user */
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'Nama_Pengguna' => ['required', 'string', 'max:100'],
            'NIK'           => ['required', 'digits:16', Rule::unique('pengguna', 'NIK')->ignore($user->ID_Pengguna, 'ID_Pengguna')],
            'Tanggal_Lahir' => ['required', 'date', 'before_or_equal:today', 'after:' . today()->subYears(120)->toDateString()],
            'No_Telepon'    => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ], [
            'Nama_Pengguna.required' => 'Nama lengkap wajib diisi.',
            'NIK.required'   => 'NIK wajib diisi.',
            'NIK.digits'     => 'NIK harus 16 digit angka.',
            'NIK.unique'     => 'NIK ini sudah terdaftar di akun lain.',
            'Tanggal_Lahir.required'        => 'Tanggal lahir wajib diisi.',
            'Tanggal_Lahir.before_or_equal' => 'Tanggal lahir tidak boleh melewati hari ini.',
            'Tanggal_Lahir.after'           => 'Tanggal lahir tidak valid.',
            'No_Telepon.required' => 'Nomor HP wajib diisi.',
            'No_Telepon.regex'    => 'Nomor HP tidak valid (contoh: 081234567890).',
        ]);

        $user->update($data);

        // Kembali ke alur pemesanan jika tadi diarahkan dari sana
        if (session()->has('url.intended')) {
            return redirect()->intended(route('pengguna.profil'))
                ->with('success', 'Profil tersimpan. Silakan lanjutkan pemesanan.');
        }

        return redirect()->route('pengguna.profil')->with('success', 'Profil berhasil disimpan.');
    }
}
