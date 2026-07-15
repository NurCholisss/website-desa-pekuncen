<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\SyaratSurat;
use Illuminate\Http\Request;

class SyaratSuratController extends Controller
{
    public function index()
    {
        $jenisSurat = JenisSurat::with('syaratSurat')->latest()->paginate(10);
        return view('admin.syarat.index', compact('jenisSurat'));
    }

    public function create()
    {
        $jenisSurat = JenisSurat::all();
        return view('admin.syarat.create', compact('jenisSurat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat_id' => 'required|exists:jenis_surat,id',
            'nama_syarat' => 'required|array',
            'nama_syarat.*' => 'required|string|max:255',
        ]);

        $syaratData = collect($request->nama_syarat)
            ->filter() // Remove empty strings
            ->map(fn($nama) => [
                'jenis_surat_id' => $request->jenis_surat_id,
                'syarat' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->toArray();

        if (!empty($syaratData)) {
            SyaratSurat::insert($syaratData);
        }

        return redirect()->route('admin.syarat-surat.index')->with('success', 'Syarat-syarat surat berhasil ditambahkan.');
    }

    public function edit(SyaratSurat $syaratSurat)
    {
        $jenisSurat = JenisSurat::all();
        return view('admin.syarat.edit', compact('syaratSurat', 'jenisSurat'));
    }

    public function update(Request $request, SyaratSurat $syaratSurat)
    {
        $request->validate([
            'jenis_surat_id' => 'required|exists:jenis_surat,id',
            'nama_syarat' => 'required|string|max:255',
        ]);

        $syaratSurat->update([
            'jenis_surat_id' => $request->jenis_surat_id,
            'syarat' => $request->nama_syarat,
        ]);
        return redirect()->route('admin.syarat-surat.index')->with('success', 'Syarat surat berhasil diupdate.');
    }

    public function destroy(SyaratSurat $syaratSurat)
    {
        $syaratSurat->delete();
        return redirect()->route('admin.syarat-surat.index')->with('success', 'Syarat surat berhasil dihapus.');
    }
}