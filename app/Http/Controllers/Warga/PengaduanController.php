<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengaduan\PengaduanRequest;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        return view('warga.pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view('warga.pengaduan.create');
    }

    public function store(PengaduanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['status'] = 'dikirim';
        
        $pengaduan = Pengaduan::create($data);

        // Handle uploaded media files (images/videos)
        if ($request->hasFile('media')) {
            $media = [];
            foreach ($request->file('media') as $file) {
                if (!$file->isValid()) continue;
                $media[] = [
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $file->store('pengaduan_media', 'public'),
                    'mime' => $file->getClientMimeType(),
                ];
            }
            if (count($media) > 0) {
                $pengaduan->update(['media' => $media]);
            }
        }

        return redirect()->route('warga.pengaduan.index')->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show(Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== auth()->id()) {
            abort(403);
        }
        
        $pengaduan->load('media');
        return view('warga.pengaduan.show', compact('pengaduan'));
    }
}