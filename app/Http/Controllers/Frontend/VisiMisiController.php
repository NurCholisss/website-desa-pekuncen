<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use App\Models\VisiMisi;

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
        $visiMisi = VisiMisi::firstOrCreate([], [
            'visi' => 'Terwujudnya Desa Pekuncen yang Maju, Mandiri, Berbudaya, dan Berkeadilan',
            'misi' => implode("\n", [
                'Meningkatkan kualitas pelayanan publik yang transparan, akuntabel, dan berbasis teknologi informasi.',
                'Mengembangkan potensi desa di bidang pertanian, pariwisata, dan UMKM untuk meningkatkan kesejahteraan masyarakat.',
                'Membangun infrastruktur desa yang merata, berkualitas, dan berkelanjutan.',
                'Meningkatkan kualitas sumber daya manusia melalui pendidikan, pelatihan, dan pemberdayaan masyarakat.',
                'Melestarikan budaya dan kearifan lokal serta menjaga kerukunan antar warga.',
                'Mewujudkan tata kelola pemerintahan desa yang bersih, bebas korupsi, dan berpihak pada masyarakat.',
            ]),
        ]);

        return view('frontend.profil.visi-misi', compact('visiMisi'));
    }

    /**
     * Halaman Perangkat Desa
     */
    public function perangkatDesa()
    {
        $perangkatDesa = PerangkatDesa::orderBy('urutan')->get()->groupBy('kategori');
        return view('frontend.perangkat-desa', compact('perangkatDesa'));
    }

    /**
     * Halaman Geografis Desa
     */
    public function geografis()
    {
        $demografi = config('demografi');
        return view('frontend.geografis', compact('demografi'));
    }
}
