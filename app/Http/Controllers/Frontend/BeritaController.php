<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('user')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);
            
        return view('frontend.berita.index', compact('berita'));
    }

    public function show($slug)
    {
        $berita = Berita::with('user')
            ->where('slug', $slug)
            ->where('published_at', '<=', now())
            ->firstOrFail();
            
        $beritaTerbaru = Berita::where('published_at', '<=', now())
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(5)
            ->get();
            
        return view('frontend.berita.show', compact('berita', 'beritaTerbaru'));
    }
}