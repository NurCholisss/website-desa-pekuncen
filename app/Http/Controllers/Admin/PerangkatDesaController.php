<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use Illuminate\Http\Request;

class PerangkatDesaController extends Controller
{
    public function index()
    {
        $perangkatDesa = PerangkatDesa::orderBy('urutan')->paginate(15);
        return view('admin.perangkat-desa.index', compact('perangkatDesa'));
    }

    public function create()
    {
        $kategoriOptions = ['kepala_desa' => 'Kepala Desa', 'sekretaris' => 'Sekretaris Desa', 'kasi' => 'Kasi', 'kaur' => 'Kaur', 'bpd' => 'BPD', 'lembaga' => 'Lembaga Kemasyarakatan'];
        return view('admin.perangkat-desa.create', compact('kategoriOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:20',
            'kategori' => 'required|in:kepala_desa,sekretaris,kasi,kaur,bpd,lembaga',
            'urutan' => 'nullable|integer|min:0',
        ]);

        PerangkatDesa::create(array_merge($validated, ['user_id' => auth()->id()]));
        return redirect()->route('admin.perangkat-desa.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(PerangkatDesa $perangkatDesa)
    {
        $kategoriOptions = ['kepala_desa' => 'Kepala Desa', 'sekretaris' => 'Sekretaris Desa', 'kasi' => 'Kasi', 'kaur' => 'Kaur', 'bpd' => 'BPD', 'lembaga' => 'Lembaga Kemasyarakatan'];
        return view('admin.perangkat-desa.edit', compact('perangkatDesa', 'kategoriOptions'));
    }

    public function update(Request $request, PerangkatDesa $perangkatDesa)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:20',
            'kategori' => 'required|in:kepala_desa,sekretaris,kasi,kaur,bpd,lembaga',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $perangkatDesa->update($validated);
        return redirect()->route('admin.perangkat-desa.index')->with('success', 'Perangkat desa berhasil diperbarui.');
    }

    public function destroy(PerangkatDesa $perangkatDesa)
    {
        $perangkatDesa->delete();
        return redirect()->route('admin.perangkat-desa.index')->with('success', 'Perangkat desa berhasil dihapus.');
    }
}
