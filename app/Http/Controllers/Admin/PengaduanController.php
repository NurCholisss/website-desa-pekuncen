<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::with('user')->latest()->paginate(10);
        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load('user','media');
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function balas(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'balasan_admin' => 'required|string',
            'status' => 'required|in:diproses,selesai',
        ]);

        $pengaduan->update([
            'balasan_admin' => $request->balasan_admin,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pengaduan.index')->with('success', 'Balasan berhasil dikirim.');
    }
}