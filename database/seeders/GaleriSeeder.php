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
            [
                'user_id' => $userId,
                'judul' => 'Pelantikan dan Pengambilan Sumpah/Janji Perangkat Desa Pekuncen',
                'deskripsi' => 'Pengambilan sumpah/janji perangkat Desa Pekuncen Kecamatan Kroya Kabupaten Cilacap di tahun 2025. Foto ini menampilkan jajaran perangkat desa bersama bupati/wakil di latar belakang, menandai komitmen pelayanan dan pemerintahan desa.',
                'thumbnail' => 'galeri-pelantikan-perangkat-desa.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'judul' => 'Rapat Pengurus PKK Desa Pekuncen',
                'deskripsi' => 'Rapat pengurus PKK Desa Pekuncen di Aula Desa Pekuncen, membahas program kerja dan pemberdayaan keluarga. Hadir para pengurus dengan dekorasi papan informasi APB Desa dan realisasi kegiatan desa di latar belakang.',
                'thumbnail' => 'galeri-rapat-pkk.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'judul' => 'Pelatihan PMT dan Edukasi Keluarga Baduta Stunting',
                'deskripsi' => 'Pelatihan penyediaan makanan tambahan (PMT), pendampingan, dan edukasi keluarga baduta terkait pencegahan stunting. Foto ini menampilkan peserta pelatihan bersama banner informasi kegiatan di ruang pertemuan desa.',
                'thumbnail' => 'galeri-pelatihan-pmt-baduta.jpg',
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
