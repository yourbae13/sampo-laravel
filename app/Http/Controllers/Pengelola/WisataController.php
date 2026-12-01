<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    public function index()
    {
        $wisataList = Wisata::where('ID_Pengelola', Auth::guard('pengelola')->id())
            ->with('vouchers')
            ->get();

        return view('pengelola.wisata.index', compact('wisataList'));
    }

    public function create()
    {
        return view('pengelola.wisata.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'Nama_Wisata' => 'required',
        'Gambar_Wisata' => 'required|image',
        'Deskripsi' => 'nullable',
    ]);

    $gambarPath = null;
    
    if ($request->hasFile('Gambar_Wisata')) {
        $gambar = $request->file('Gambar_Wisata');
        $namaFile = time() . '_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
        
        // Simpan file
        $gambar->storeAs('wisata', $namaFile, 'public'); // ✅ Simpan ke public disk
        
        // Simpan HANYA nama file, bukan full path
        $gambarPath = $namaFile; // ✅ Hanya nama file
    }

    Wisata::create([
        'ID_Pengelola' => Auth::guard('pengelola')->id(),
        'Nama_Wisata' => $request->Nama_Wisata,
        'Harga_Tiket_Dewasa' => $request->Harga_Tiket_Dewasa,
        'Harga_Tiket_Anak' => $request->Harga_Tiket_Anak,
        'Jam_Operasional' => $request->Jam_Operasional,
        'Kategori' => $request->Kategori,
        'Lokasi_Tempat' => $request->Lokasi_Tempat,
        'Gambar_Wisata' => $gambarPath, // ✅ Simpan nama file saja
        'Deskripsi' => $request->Deskripsi,
        'status' => 'pending', // ✅ Tambah status default
    ]);

    return redirect()->route('pengelola.wisata.index')
        ->with('success', 'Wisata berhasil ditambahkan');
}
public function edit($id)
{
    $wisata = Wisata::findOrFail($id);
    
    if ($wisata->ID_Pengelola != Auth::guard('pengelola')->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('pengelola.wisata.edit', compact('wisata'));
}

public function update(Request $request, $id)
{
    $wisata = Wisata::findOrFail($id);
    
    if ($wisata->ID_Pengelola != Auth::guard('pengelola')->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    $request->validate([
        'Nama_Wisata' => 'required|string|max:255',
        'Harga_Tiket_Dewasa' => 'required|integer|min:0',
        'Harga_Tiket_Anak' => 'required|integer|min:0',
        'Jam_Operasional' => 'required|string|max:50',
        'Kategori' => 'required|string',
        'Lokasi_Tempat' => 'required|url',
        'Gambar_Wisata' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        'Deskripsi' => 'nullable|string',
    ]);

    if ($request->hasFile('Gambar_Wisata')) {
        // Hapus gambar lama jika ada
        if ($wisata->Gambar_Wisata && Storage::exists('public/wisata/' . $wisata->Gambar_Wisata)) {
            Storage::delete('public/wisata/' . $wisata->Gambar_Wisata);
        }
        
        $gambar = $request->file('Gambar_Wisata');
        $namaFile = time() . '_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
        
        // Simpan file
        $gambar->storeAs('wisata', $namaFile, 'public');
        
        // Simpan HANYA nama file
        $wisata->Gambar_Wisata = $namaFile;
    }

    $wisata->update([
        'Nama_Wisata' => $request->Nama_Wisata,
        'Harga_Tiket_Dewasa' => $request->Harga_Tiket_Dewasa,
        'Harga_Tiket_Anak' => $request->Harga_Tiket_Anak,
        'Jam_Operasional' => $request->Jam_Operasional,
        'Kategori' => $request->Kategori,
        'Lokasi_Tempat' => $request->Lokasi_Tempat,
        'Deskripsi' => $request->Deskripsi,
    ]);

    return redirect()->route('pengelola.wisata.index')
        ->with('success', 'Wisata berhasil diperbarui!');
}
public function destroy($id)
{
    $wisata = Wisata::findOrFail($id);
    
    if ($wisata->ID_Pengelola != Auth::guard('pengelola')->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    if ($wisata->Gambar_Wisata && Storage::exists('public/' . $wisata->Gambar_Wisata)) {
        Storage::delete('public/' . $wisata->Gambar_Wisata);
    }
    
    $wisata->delete();
    
    return redirect()->route('pengelola.wisata.index')
        ->with('success', 'Wisata berhasil dihapus!');
}
}
