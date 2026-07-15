<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $pengaduan = [
            [
                'user_id' => 2,
                'judul' => 'Jalan Rusak di Depan Rumah',
                'isi' => 'Jalan di depan rumah saya sudah rusak parah dan membahayakan keselamatan. Mohon segera diperbaiki agar tidak terjadi kecelakaan.',
                'status' => 'selesai',
                'balasan_admin' => 'Terima kasih atas laporan Anda. Kami sudah mencatat masalah ini dan akan melakukan perbaikan dalam waktu dekat.',
            ],
            [
                'user_id' => 3,
                'judul' => 'Masalah Aliran Air Bersih',
                'isi' => 'Aliran air bersih ke rumah saya sering terputus. Hal ini sangat mengganggu aktivitas sehari-hari keluarga saya.',
                'status' => 'diproses',
                'balasan_admin' => 'Kami sedang melakukan pengecekan pada sistem distribusi air. Tim teknis akan mengunjungi lokasi Anda dalam 2-3 hari ke depan.',
            ],
            [
                'user_id' => 4,
                'judul' => 'Pencahayaan Jalan Kurang',
                'isi' => 'Pencahayaan di jalan perumahan RT 04 sangat kurang terutama di malam hari, membuat lingkungan terasa kurang aman.',
                'status' => 'selesai',
                'balasan_admin' => 'Kami akan menambah lampu jalan di area tersebut. Silakan menunggu berita selanjutnya dari pemerintah desa.',
            ],
            [
                'user_id' => 5,
                'judul' => 'Kebersihan Lingkungan',
                'isi' => 'Tumpukan sampah sering tidak diangkut tepat waktu oleh petugas kebersihan, sehingga lingkungan menjadi kotor dan kurang sehat.',
                'status' => 'dikirim',
                'balasan_admin' => null,
            ],
            [
                'user_id' => 6,
                'judul' => 'Kebisingan dari Tetangga',
                'isi' => 'Tetangga saya sering membuat kebisingan pada malam hari hingga larut malam. Mohon ada tindakan dari pemerintah desa untuk mengatasi hal ini.',
                'status' => 'diproses',
                'balasan_admin' => 'Kami telah menghubungi pihak yang bersangkutan untuk membahas masalah ini secara baik-baik dan damai.',
            ],
            [
                'user_id' => 7,
                'judul' => 'Permintaan Perbaikan Drainase',
                'isi' => 'Sistem drainase di depan rumah saya tersumbat dan menyebabkan genangan air saat hujan. Ini dapat menyebabkan banjir.',
                'status' => 'selesai',
                'balasan_admin' => 'Terima kasih telah melaporkan. Tim kami akan melakukan pembersihan drainase minggu depan.',
            ],
        ];

        foreach ($pengaduan as $item) {
            Pengaduan::create($item);
        }
    }
}
