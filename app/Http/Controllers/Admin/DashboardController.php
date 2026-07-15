<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\PengajuanSurat;
use App\Models\Pengaduan;
use App\Models\Galeri;
use App\Models\User;
use App\Models\Umkm;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalPengajuan = PengajuanSurat::count();
        $pengajuanPending = PengajuanSurat::where('status', 'pending')->count();
        $totalPengaduan = Pengaduan::count();
        $totalWarga = User::where('role', 'warga')->count();
        $totalUmkm = Umkm::count();
        
        $pengajuanTerbaru = PengajuanSurat::with('user', 'jenisSurat')
            ->latest()
            ->take(5)
            ->get();
        
        $pengaduanTerbaru = Pengaduan::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalBerita', 'totalGaleri', 'totalPengajuan', 'pengajuanPending',
            'totalPengaduan', 'totalWarga', 'totalUmkm', 'pengajuanTerbaru',
            'pengaduanTerbaru'
        ));
    }
}