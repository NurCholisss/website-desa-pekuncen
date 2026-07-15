<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Umkm;
use App\Models\Transparansi;

class HomeController extends Controller
{
    public function index()
    {
        $beritaTerbaru = Berita::published()->latest('published_at')->take(3)->get();
        $galeriTerbaru = Galeri::published()->latest('published_at')->take(3)->get();
        $umkmTerbaru = Umkm::published()->latest('published_at')->take(3)->get();
        $pengumuman = Berita::published()->latest('published_at')->take(3)->get();
        $demografi = config('demografi');
        
        return view('frontend.home', compact('beritaTerbaru', 'galeriTerbaru', 'umkmTerbaru', 'pengumuman', 'demografi'));
    }

    public function visiMisi()
    {
        return view('frontend.visi-misi');
    }

    public function perangkatDesa()
    {
        return view('frontend.perangkat-desa');
    }

    public function layanan()
    {
        return view('frontend.layanan');
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}