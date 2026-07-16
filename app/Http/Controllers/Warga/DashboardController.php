<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengajuan = PengajuanSurat::where('user_id', auth()->id())->count();
        $pengajuanPending = PengajuanSurat::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->count();
        $totalPengaduan = Pengaduan::where('user_id', auth()->id())->count();
        
        $pengajuanTerbaru = PengajuanSurat::with('jenisSurat')
            ->where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        $pengaduanTerbaru = Pengaduan::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();
        
        return view('warga.dashboard', compact(
            'totalPengajuan', 'pengajuanPending', 'totalPengaduan', 'pengajuanTerbaru', 'pengaduanTerbaru'
        ));
    }

    public function profil()
    {
        $user = auth()->user();
        return view('warga.profil.index', compact('user'));
    }

    public function editProfil()
    {
        $user = auth()->user();
        return view('warga.profil.edit', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ]);

        $user = auth()->user();
        $user->update($request->only('name', 'no_hp', 'alamat'));

        return redirect()->route('warga.profil')->with('success', 'Profil berhasil diupdate.');
    }
}