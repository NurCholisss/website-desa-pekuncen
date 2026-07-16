<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::where('nik', '3301061311020002')->value('id') ?? 1;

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

        $pengaduanNurCholis = [
            [
                'user_id' => $userId,
                'judul' => 'Permintaan Pembangunan MCK Umum',
                'isi' => 'Kami membutuhkan pembangunan MCK umum di RT 05 RW 05 karena fasilitas yang ada sudah tidak layak. Hal ini penting untuk menjaga kebersihan dan kesehatan warga.',
                'status' => 'diproses',
                'balasan_admin' => 'Terima kasih atas laporannya. Kami akan mengajukan anggaran dan melakukan survei lokasi secepatnya.',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Listrik Padam Sering di Malam Hari',
                'isi' => 'Listrik di lingkungan RT 05 RW 05 sering padam pada malam hari sehingga mengganggu aktivitas keluarga dan keamanan.',
                'status' => 'diproses',
                'balasan_admin' => 'Tim listrik desa akan meninjau kondisi jaringan dan segera melakukan perbaikan.',
            ],
            [
                'user_id' => $userId,
                'judul' => 'Permintaan Perbaikan Jalan Setapak Menuju Posyandu',
                'isi' => 'Jalan setapak menuju posyandu di lingkungan kami rusak dan licin saat hujan. Mohon dilakukan perbaikan demi keamanan ibu dan anak.',
                'status' => 'dikirim',
                'balasan_admin' => null,
            ],
        ];

        foreach ($pengaduanNurCholis as $item) {
            Pengaduan::updateOrCreate(
                ['user_id' => $item['user_id'], 'judul' => $item['judul']],
                $item
            );
        }
    }
}
