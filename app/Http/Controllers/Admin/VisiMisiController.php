<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisiMisi\UpdateVisiMisiRequest;
use App\Models\VisiMisi;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visiMisi = VisiMisi::firstOrCreate([], [
            'user_id' => auth()->id(),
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

        return view('admin.visi-misi.index', compact('visiMisi'));
    }

    public function update(UpdateVisiMisiRequest $request)
    {
        $visiMisi = VisiMisi::firstOrCreate([]);
        $visiMisi->update(array_merge($request->validated(), ['user_id' => auth()->id()]));

        return redirect()->route('admin.visi-misi.index')->with('success', 'Visi & Misi berhasil diperbarui.');
    }
}
