<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PengajuanSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::with('jenisSurat')
            ->where('user_id', auth()->id());
        
        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $pengajuan = $query->latest()->paginate(10);
        return view('warga.pengajuan-surat.index', compact('pengajuan'));
    }

    public function create()
    {
        $jenisSurat = JenisSurat::with('syaratSurat')->get();
        return view('warga.pengajuan-surat.create', compact('jenisSurat'));
    }

    public function store(Request $request)
    {
        // Validasi request
        $request->validate([
            'jenis_surat_id' => 'required|exists:jenis_surat,id',
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048', // max 2MB per file
        ]);

        DB::transaction(function () use ($request) {
            // Generate kode pengajuan unik
            $kodePengajuan = 'SURAT-' . date('Ymd') . '-' . Str::upper(Str::random(6));
            
            // Simpan data pengajuan
            $pengajuan = PengajuanSurat::create([
                'user_id' => auth()->id(),
                'jenis_surat_id' => $request->jenis_surat_id,
                'kode_pengajuan' => $kodePengajuan,
                'status' => 'pending',
                'tanggal_pengajuan' => now(),
            ]);

            // Simpan semua file yang diupload ke kolom JSON 'files'
            $filesData = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('pengajuan_surat/' . $pengajuan->id, 'public');
                    $filesData[] = [
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                    ];
                }
            }

            if (!empty($filesData)) {
                $pengajuan->files = $filesData;
                $pengajuan->save();
            }
        });

        return redirect()->route('warga.pengajuan-surat.index')
            ->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        if ($pengajuanSurat->user_id !== auth()->id()) {
            abort(403);
        }
        $pengajuanSurat->load('jenisSurat');
        return view('warga.pengajuan-surat.show', compact('pengajuanSurat'));
    }
}