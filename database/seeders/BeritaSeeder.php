<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->value('id') ?? 1;

        $berita = [
            [
                'user_id' => $userId,
                'judul' => 'Gebyar Budaya - Seni Cowong Banyumasan Wulan Sari Wungu',
                'konten' => 'Desa Pekuncen merayakan kekayaan budaya lokal melalui Gebyar Budaya yang menampilkan Seni Cowong Banyumasan "Wulan Sari Wungu". Acara berlangsung Kamis, 08 Juni 2023 di Jl. Kediri RT 02 RW 06 Desa Pekuncen, Kroya. Kegiatan ini merupakan bagian dari upaya pelestarian budaya tradisional dan pemberdayaan masyarakat. Sejumlah seniman dan masyarakat turut meramaikan acara dengan pertunjukan yang memukau.',
                'thumbnail' => 'berita-gebyar-budaya.jpg',
                'published_at' => '2023-06-08 10:00:00',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Nonton Bareng Kualifikasi Piala Dunia: Indonesia vs Brunei Darussalam',
                'konten' => 'Desa Pekuncen mengadakan acara Nonton Bareng Kualifikasi Piala Dunia dengan pertandingan Indonesia melawan Brunei Darussalam. Acara berlangsung Kamis, 12 Oktober 2023 pukul 18:30 WIB di Taman Desa Pekuncen. Dengan motto "Paher Se Kampung", kegiatan ini menjadi sarana untuk mempererat kebersamaan warga desa dalam menyaksikan laga penting tim nasional. Tiket masuk gratis terbuka untuk umum.',
                'thumbnail' => 'berita-nonton-bareng.jpg',
                'published_at' => '2023-10-12 14:00:00',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Sunday Morning Pekuncen_Kroya: Senam, Pujasera, Fashion & Gelar UMKM',
                'konten' => 'Program Sunday Morning Pekuncen_Kroya hadir sebagai kegiatan rutin yang menggabungkan berbagai aktivitas positif untuk masyarakat. Kegiatan meliputi senam pagi, pujasera (jajanan pasar), fashion dan gelar UMKM lokal. Program ini juga didukung dengan berbagai acara hiburan dan penampilan seni yang melibatkan komunitas lokal. Sunday Morning menjadi ajang yang ditunggu-tunggu warga untuk berkumpul, berinteraksi, dan mendukung pengembangan ekonomi lokal melalui partisipasi UMKM setempat.',
                'thumbnail' => 'berita-sunday-morning.jpg',
                'published_at' => now(),
            ],
        ];

        foreach ($berita as $item) {
            $item['slug'] = Str::slug($item['judul']);

            Berita::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
