<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class VisiMisiController extends Controller
{
    /**
     * Halaman Profil Desa (Utama)
     */
    public function index()
    {
        return view('frontend.profil.index');
    }

    /**
     * Halaman Sejarah Desa
     */
    public function sejarah()
    {
        return view('frontend.sejarah');
    }

    /**
     * Halaman Visi & Misi
     */
    public function visiMisi()
    {
        return view('frontend.profil.visi-misi');
    }

    /**
     * Halaman Perangkat Desa
     */
    public function perangkatDesa()
    {
        return view('frontend.perangkat-desa');
    }
}