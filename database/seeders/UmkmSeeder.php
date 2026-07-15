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
                'nama' => 'Warung Sederhana Pak Budi',
                'deskripsi' => 'Menyajikan masakan rumahan dan sambal khas desa dengan bahan lokal segar setiap hari.',
                'alamat' => 'Jalan Raya Desa No. 12',
                'kontak' => '081234567890',
                'thumbnail' => 'umkm-warung-pak-budi.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Kerajinan Anyaman Bu Siti',
                'deskripsi' => 'Membuat tas, topi, dan hiasan rumah dari bambu dan rotan dengan motif tradisional.',
                'alamat' => 'RT 05 RW 02, Dusun Tengah',
                'kontak' => '081298765432',
                'thumbnail' => 'umkm-anyaman-bu-siti.jpg',
                'published_at' => now(),
            ],
            [
                'user_id' => $userId,
                'kategori' => 'umkm',
                'nama' => 'Butik Tenun Desa',
                'deskripsi' => 'Menjual kain tenun, pakaian tradisional, dan aksesoris karya pengrajin lokal.',
                'alamat' => 'Jl. Merdeka No. 9',
                'kontak' => '081298761234',
                'thumbnail' => 'umkm-butik-tenun.jpg',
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
