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
            [
                'user_id' => $userId,
                'judul' => 'Pemdes Cup Pekuncen 2025: Total Hadiah 22 Juta Rupiah',
                'konten' => 'Poster ini menampilkan informasi utama Pemdes Cup Pekuncen 2025: total hadiah 22 juta rupiah, sponsor Cahaya Samudra, dan jadwal turnamen 13–28 September 2025. Pertandingan akan digelar di Lapangan Giri Kamandaka, Desa Pekuncen, Kroya, dengan kickoff pukul 16:00 WIB, dan menampilkan kemeriahan olahraga serta dukungan komunitas setempat.',
                'thumbnail' => 'berita-pemdes-cup-hadiah.jpg',
                'published_at' => '2025-09-10 08:00:00',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Jadwal 16 Besar Pemdes Cup Desa Pekuncen 2025',
                'konten' => 'Bagan pertandingan 16 besar Pemdes Cup Desa Pekuncen 2025 memperlihatkan fase awal turnamen dari 13 hingga 20 September, dengan babak selanjutnya pada 21, 22, 23, 24, 25, 26, dan final tanggal 28 September. Turnamen akan dibuka pukul 13:00 WIB dengan hiburan barongsai Singa Timur Purwokerto dan lokasi pertandingan di Lapangan Giri Kamandaka.',
                'thumbnail' => 'berita-pemdes-cup-jadwal.jpg',
                'published_at' => '2025-09-12 09:00:00',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Tunas Timur Juara Pemdes Cup 2025 Pekuncen',
                'konten' => 'Kompilasi foto tim Tunas Timur merayakan kemenangan mereka di Pemdes Cup 2025 Pekuncen. Gambar menampilkan para pemain, pelatih, dan suporter bersama piala juara, memperlihatkan atmosfer kebanggaan dan prestasi setelah turnamen yang sukses dan penuh semangat antar klub lokal.',
                'thumbnail' => 'berita-pemdes-cup-champions.jpg',
                'published_at' => '2025-09-29 10:00:00',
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
