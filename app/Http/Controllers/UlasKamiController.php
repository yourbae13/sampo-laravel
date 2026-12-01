<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Ulas Kami": ulasan pengguna terhadap website SAMPO (disimpan di tabel ulasan_website).
 */
class UlasKamiController extends Controller
{
    public function index()
    {
        return view('ulas-kami', ['user' => Auth::guard('web')->user()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => ['required', 'string', 'max:100'],
            'ulasan' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'nama.required'   => 'Nama wajib diisi.',
            'ulasan.required' => 'Ulasan wajib diisi.',
            'ulasan.min'      => 'Ulasan terlalu pendek.',
            'ulasan.max'      => 'Ulasan maksimal 1000 karakter.',
        ]);

        DB::table('ulasan_website')->insert([
            'ID_Pengguna' => Auth::guard('web')->id(),
            'Nama'        => trim($data['nama']),
            'Ulasan'      => trim($data['ulasan']),
            'Dibuat_Pada' => now(),
        ]);

        return redirect()->route('review')->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
