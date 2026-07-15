<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Galeri\StoreGaleriRequest;
use App\Models\Galeri;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::with('user')->latest()->paginate(10);
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(StoreGaleriRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['judul']);
        if (!$data['published_at']) {
            $data['published_at'] = now();
        }
        
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('galeri', 'public');
        }

        $galeri = Galeri::create($data);
        
        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dibuat.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(StoreGaleriRequest $request, Galeri $galeri)
    {
        $data = $request->validated();
        
        if ($request->hasFile('thumbnail')) {
            // Hapus thumbnail lama jika ada
            if ($galeri->thumbnail && Storage::disk('public')->exists($galeri->thumbnail)) {
                Storage::disk('public')->delete($galeri->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('galeri', 'public');
        }

        $galeri->update($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diupdate.');
    }

    public function destroy(Galeri $galeri)
    {
        // Hapus thumbnail
        if ($galeri->thumbnail && Storage::disk('public')->exists($galeri->thumbnail)) {
            Storage::disk('public')->delete($galeri->thumbnail);
        }

        $galeri->delete();
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil dihapus.');
    }
}
