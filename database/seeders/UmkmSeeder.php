<?php

namespace Database\Seeders;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->value('id') ?? 1;

        $umkm = [
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Warung Makan Mbak Rum',
                'deskripsi' => 'Warung makan khas dengan berbagai menu masakan rumahan dan jajanan lokal yang siap disajikan setiap hari. Lokasi: https://maps.app.goo.gl/qwLKGiqbZzgEutes8',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '081234567890',
                'thumbnail' => 'umkm-warung-makan-mbak-rum.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Bordir Alfauzi',
                'deskripsi' => 'Usaha bordir lokal yang memproduksi berbagai kebutuhan fashion dan aksesoris dengan kualitas rapi dan motif khas. Lokasi: https://maps.app.goo.gl/wp4WmBvMXdMJucbQ7',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '081298765432',
                'thumbnail' => 'umkm-bordir-alfauzi.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Lidi Berkah',
                'deskripsi' => 'UMKM kerajinan lidi yang mengolah bahan alam menjadi produk handcraft dan kebutuhan rumah tangga yang bernilai jual tinggi. Lokasi: https://maps.app.goo.gl/zR6JkiLwC9r9K2668',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '081298761234',
                'thumbnail' => 'umkm-lidi-berkah.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Pusat industri aneka jenis sikat Cilacap',
                'deskripsi' => 'Usaha dagang lokal yang menyediakan kebutuhan sehari-hari dan produk kerajinan masyarakat setempat. Lokasi: https://maps.app.goo.gl/tJHWnQazxtfVrbDbA',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '081299998888',
                'thumbnail' => 'umkm-toko-maju-jaya.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Cimol Keju',
                'deskripsi' => 'Usaha jajanan cimol keju dengan cita rasa gurih dan pedas yang digemari warga. Lokasi: https://maps.app.goo.gl/Vk9odtYMYu4vSs9X8',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '0882003101151',
                'thumbnail' => 'umkm-cimol-keju.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Nasi Mercon Bang Bre',
                'deskripsi' => 'Nasi mercon pedas khas dengan sambal istimewa dan lauk pilihan. Lokasi: https://maps.app.goo.gl/JzcVxCC9AhFc8iDJ9',
                'alamat' => 'Desa Pekuncen, Kecamatan Kroya, Cilacap',
                'kontak' => '0882003101151',
                'thumbnail' => 'umkm-nasi-mercon-bang-bre.jpg',
                'published_at' => now(),
            ],
        ];

        foreach ($umkm as $item) {
            $item['slug'] = Str::slug($item['nama']);

            Umkm::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
