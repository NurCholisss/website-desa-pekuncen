<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Services\SuratService;
use Illuminate\Http\Request;

class PengajuanSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::with('user', 'jenisSurat');
        
        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Search by kode, pemohon name/nik, or jenis surat
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_pengajuan', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('nik', 'like', "%{$q}%");
                    })
                    ->orWhereHas('jenisSurat', function ($j) use ($q) {
                        $j->where('nama_surat', 'like', "%{$q}%");
                    });
            });
        }
        
        $pengajuan = $query->latest()->paginate(15)->withQueryString();
        
        return view('admin.pengajuan-surat.index', compact('pengajuan'));
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        $pengajuanSurat->load('user', 'jenisSurat');
        return view('admin.pengajuan-surat.show', compact('pengajuanSurat'));
    }

    public function verifikasi(Request $request, PengajuanSurat $pengajuanSurat)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        SuratService::updateStatus($pengajuanSurat, $request->status, $request->catatan_admin);
        
        $message = "Status pengajuan berhasil diubah menjadi " . ucfirst($request->status);
        return redirect()->route('admin.pengajuan-surat.index')->with('success', $message);
    }

    public function cetak(PengajuanSurat $pengajuanSurat)
    {
        // Implementasi cetak surat (bisa menggunakan DOMPDF atau view khusus)
        return view('admin.pengajuan-surat.cetak', compact('pengajuanSurat'));
    }
}