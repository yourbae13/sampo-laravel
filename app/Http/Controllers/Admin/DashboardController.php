<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use App\Models\PengelolaWisata;
class DashboardController extends Controller
{
public function dashboard()
{
    // Ambil semua data sekaligus untuk performance
    $wisataPending = Wisata::pending()->with('pengelola');
    $wisataApproved = Wisata::approved()->with('pengelola');
    
    $data = [
        // Statistik
        'pendingCount' => $wisataPending->count(),
        'approvedCount' => $wisataApproved->count(),
        'rejectedCount' => Wisata::rejected()->count(),
        'pengelolaCount' => PengelolaWisata::count(),
        
        // Data untuk tabel (5 terbaru pending)
        'wisataList' => $wisataPending->get(),
        
        // Data untuk recent approved (5 terbaru)
        'recentApproved' => $wisataApproved->get(),
    ];
    
    return view('admin.dashboard', $data);
}
}