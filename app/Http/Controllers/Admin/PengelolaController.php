<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Registrasi akun Pengelola Wisata hanya dilakukan oleh Admin.
 */
class PengelolaController extends Controller
{
    public function index()
    {
        $pengelola = DB::table('pengelola_wisata as p')
            ->leftJoin('wisata as w', 'w.ID_Pengelola', '=', 'p.ID_Pengelola')
            ->groupBy('p.ID_Pengelola', 'p.Nama_Pengelola', 'p.Email', 'p.NIP')
            ->orderByDesc('p.ID_Pengelola')
            ->get([
                'p.ID_Pengelola', 'p.Nama_Pengelola', 'p.Email', 'p.NIP',
                DB::raw('COUNT(w.ID_Wisata) as jumlah_wisata'),
                DB::raw("SUM(w.status = 'approved') as wisata_disetujui"),
            ]);

        return view('admin.pengelola.index', compact('pengelola'));
    }

    public function store(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:50'],
            'nip'      => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:50',
                           'unique:pengelola_wisata,Email', 'unique:pengguna,Email', 'unique:admin,Email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Nama pengelola wajib diisi.',
            'nip.required'       => 'NIP wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah dipakai akun lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        DB::table('pengelola_wisata')->insert([
            'Nama_Pengelola' => trim($data['name']),
            'NIP'            => trim($data['nip']),
            'Email'          => $data['email'],
            'Password'       => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.pengelola.index')
            ->with('success', "Akun pengelola {$data['name']} berhasil didaftarkan. Pengelola bisa login dengan email {$data['email']}.");
    }
}
