<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Anggaran\AnggaranRequest;
use App\Models\Anggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggaran = Anggaran::latest()->paginate(10);
        return view('admin.anggaran.index', compact('anggaran'));
    }

    public function create()
    {
        return view('admin.anggaran.create');
    }

    public function store(AnggaranRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('file_excel');
        $path = $file->store('apbdes', 'public');

        $anggaran = Anggaran::create([
            'file_excel' => $path,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return redirect()->route('admin.anggaran.index')->with('success', 'File APBDes berhasil diunggah.');
    }

    public function edit(Anggaran $anggaran)
    {
        return view('admin.anggaran.edit', compact('anggaran'));
    }

    public function update(Request $request, Anggaran $anggaran)
    {
        $rules = [
            'file_excel' => 'nullable|file|mimes:xlsx,xls|max:10240',
            'keterangan' => 'nullable|string',
        ];

        $data = $request->validate($rules);

        if ($request->hasFile('file_excel')) {
            // Delete old file
            if ($anggaran->file_excel) {
                Storage::disk('public')->delete($anggaran->file_excel);
            }
            $path = $request->file('file_excel')->store('apbdes', 'public');
            $data['file_excel'] = $path;
        }

        $anggaran->update($data);

        return redirect()->route('admin.anggaran.index')->with('success', 'File APBDes berhasil diperbarui.');
    }

    public function destroy(Anggaran $anggaran)
    {
        if ($anggaran->file_excel) {
            Storage::disk('public')->delete($anggaran->file_excel);
        }
        $anggaran->delete();
        return redirect()->route('admin.anggaran.index')->with('success', 'File APBDes berhasil dihapus.');
    }

    public function download(Anggaran $anggaran)
    {
        return Storage::disk('public')->download($anggaran->file_excel);
    }

    public function file(Anggaran $anggaran)
    {
        $path = storage_path('app/public/' . $anggaran->file_excel);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    }

    public function preview(Anggaran $anggaran)
    {
        return view('anggaran.preview', compact('anggaran'));
    }
}