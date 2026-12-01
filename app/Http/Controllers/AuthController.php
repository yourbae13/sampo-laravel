<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function daftarForm()
    {
        return redirect('/login?tab=daftar');
    }

    public function registerPengguna(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $request->validate([
            'name' => 'required|string|max:100',
            // email tidak boleh sudah dipakai akun pengguna, pengelola, maupun admin
            'email' => 'required|email|max:100|unique:pengguna,Email|unique:pengelola_wisata,Email|unique:admin,Email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        DB::table('pengguna')->insert([
            'Nama_Pengguna' => trim($request->name),
            'Email'          => $request->email,
            'Password'       => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // =========================
    // TAMPILKAN FORM LOGIN (UNTUK SEMUA)
    // =========================
    public function loginForm()
    {
        // Foto latar: public/img/hero.jpg bila ada, jika tidak foto wisata alam yang disetujui
        $hero = file_exists(public_path('img/hero.jpg')) ? asset('img/hero.jpg') : null;
        if (!$hero) {
            $foto = DB::table('wisata')->where('status', 'approved')->whereNotNull('Gambar_Wisata')
                ->orderByRaw("LOWER(Kategori) = 'alam' DESC")->orderByDesc('ID_Wisata')->value('Gambar_Wisata');
            $hero = $foto ? asset('storage/wisata/' . $foto) : null;
        }

        return view('auth.login', compact('hero')); // Form login yang sama untuk semua
    }

    // =========================
    // PROSES LOGIN UNTUK 3 ROLE
    // =========================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // =========================
        // 1. CEK ADMIN PERTAMA (Priority)
        // =========================
        $admin = Admin::where('Email', $email)->first();
        if ($admin && Hash::check($password, $admin->Password)) {
            // Login sebagai admin
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // =========================
        // 2. CEK PENGELOLA
        // =========================
        $pengelola = DB::table('pengelola_wisata')
                      ->where('Email', $email)
                      ->first();
        
        if ($pengelola && Hash::check($password, $pengelola->Password)) {
            // Login sebagai pengelola
            // Note: Jika ada Model PengelolaWisata, pakai Auth::guard('pengelola')
            Auth::guard('pengelola')->loginUsingId($pengelola->ID_Pengelola);
            $request->session()->regenerate();
            return redirect('/pengelola/dashboard');
        }

        // =========================
        // 3. CEK USER BIASA (terakhir)
        // =========================
        if (Auth::guard('web')->attempt([
            'email' => $email,
            'password' => $password
        ])) {
            $request->session()->regenerate();
            return redirect()->route('pengguna.home'); // Sesuaikan route home
        }

        // =========================
        // JIKA SEMUA GAGAL
        // =========================
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    // =========================
    // LOGOUT DARI SEMUA GUARD
    // =========================
    public function logout(Request $request)
    {
        // Logout dari semua guard sekaligus
        Auth::guard('web')->logout();
        Auth::guard('pengelola')->logout();
        Auth::guard('admin')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}