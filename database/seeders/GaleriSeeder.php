<?php

namespace Database\Seeders;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->value('id') ?? 1;

        $galeri = [
            [
                'user_id' => $userId,
                'judul' => 'Kegiatan Rohani',
                'deskripsi' => 'Pengajian dalam rangka Sedekah Bumi. Kegiatan ini diselenggarakan sebagai wujud rasa syukur kepada Tuhan atas limpahan hasil panen, memohon keselamatan desa (bersih desa), dan mempererat kerukunan antarwarga.',
                'thumbnail' => 'galeri-kegiatan-rohani.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'judul' => 'Kegiatan Kemasyarakatan',
                'deskripsi' => 'Pelayanan kesehatan dasar berbasis sistem 5 meja: pendaftaran, penimbangan dan pengukuran, pencatatan (KMS/buku KIA), penyuluhan kesehatan, dan pelayanan medis.',
                'thumbnail' => 'galeri-kemasyarakatan.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'judul' => 'Kegiatan Gotong Royong',
                'deskripsi' => 'Kegiatan ibu-ibu gotong royong menanam bibit bawang dan pembagian bibit pohon buah jambu kristal dan durian.',
                'thumbnail' => 'galeri-gotong-royong.jpg',
                'published_at' => now(),
            ],
        ];

        foreach ($galeri as $item) {
            $item['slug'] = Str::slug($item['judul']);

            Galeri::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
