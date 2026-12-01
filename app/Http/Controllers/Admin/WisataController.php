<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WisataController extends Controller
{
    // ✅ DASHBOARD ADMIN - FIXED (HANYA COUNTER, TIDAK ADA $wisataList)

    // ✅ HELPER METHOD UNTUK TAB SYSTEM
    private function getTabData($wisataQuery, $viewMode)
    {
        return [
            'wisataList' => $wisataQuery->get(),
            'viewMode' => $viewMode,
            'pendingCount' => Wisata::pending()->count(),
            'approvedCount' => Wisata::approved()->count(),
            'rejectedCount' => Wisata::rejected()->count(),
        ];
    }

    // ✅ LIST WISATA PENDING (UNTUK TAB PENDING)
    public function pendingWisata()
    {
        $data = $this->getTabData(
            Wisata::pending()->with('pengelola'),
            'pending'
        );
        return view('admin.wisata.pending', $data);
    }

    // ✅ LIST WISATA DISETUJUI (UNTUK TAB APPROVED)
    public function approvedWisata()
    {
        $data = $this->getTabData(
            Wisata::approved()->with(['pengelola', 'admin']),
            'approved'
        );
        return view('admin.wisata.approved', $data);
    }

    // ✅ LIST WISATA DITOLAK (UNTUK TAB REJECTED)
    public function rejectedWisata()
    {
        $data = $this->getTabData(
            Wisata::rejected()->with(['pengelola', 'admin']),
            'rejected'
        );
        return view('admin.wisata.rejected', $data);
    }

    // ✅ APPROVE WISATA
     public function show($id)
{
    // Redirect langsung ke halaman pending
    return redirect()->route('admin.wisata.pending');
}
    
    // ✅ METHOD GET DETAIL (UNTUK AJAX)
    public function getDetail($id)
    {
        try {
            $wisata = Wisata::with([
            'pengelola',
            'vouchers', // jika ada
            'admin' // jika ada
        ])->findOrFail($id);
            return response()->json([
                'success' => true,
                'wisata' => $wisata
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Wisata tidak ditemukan'
            ], 404);
        }
    }
    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);

        $wisata = Wisata::findOrFail($id);
        
        $wisata->update([
            'status' => 'approved',
            'approved_by' => Auth::guard('admin')->id(),
            'approved_at' => now(),
            'alasan_penolakan' => null,
        ]);

        return redirect()->route('admin.wisata.pending')
            ->with('success', 'Wisata berhasil disetujui!');
    }

    // ✅ REJECT WISATA
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        $wisata = Wisata::findOrFail($id);
        
        $wisata->update([
            'status' => 'rejected',
            'alasan_penolakan' => $request->alasan_penolakan,
            'approved_by' => Auth::guard('admin')->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.wisata.pending')
            ->with('success', 'Wisata berhasil ditolak!');
    }
}