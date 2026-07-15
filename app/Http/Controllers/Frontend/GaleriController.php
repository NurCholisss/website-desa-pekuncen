<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::with('user')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);
            
        return view('frontend.galeri.index', compact('galeri'));
    }

    public function show($slug)
    {
        $galeri = Galeri::with('user')
            ->where('slug', $slug)
            ->where('published_at', '<=', now())
            ->firstOrFail();
            
        $galeriTerbaru = Galeri::where('published_at', '<=', now())
            ->where('id', '!=', $galeri->id)
            ->latest('published_at')
            ->take(5)
            ->get();
            
        return view('frontend.galeri.show', compact('galeri', 'galeriTerbaru'));
    }
}
