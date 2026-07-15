<?php

namespace Database\Seeders;

use App\Models\PengajuanSurat;
use Illuminate\Database\Seeder;

class PengajuanSuratSeeder extends Seeder
{
    public function run(): void
    {
        $pengajuanSurat = [
            [
                'user_id' => 2,
                'jenis_surat_id' => 1,
                'kode_pengajuan' => 'PS-2026-0001',
                'status' => 'selesai',
                'catatan_admin' => 'Berhasil diproses',
                'tanggal_pengajuan' => '2026-06-15',
                'tanggal_selesai' => '2026-06-20',
            ],
            [
                'user_id' => 3,
                'jenis_surat_id' => 2,
                'kode_pengajuan' => 'PS-2026-0002',
                'status' => 'diproses',
                'catatan_admin' => 'Sedang dalam proses verifikasi',
                'tanggal_pengajuan' => '2026-06-22',
                'tanggal_selesai' => null,
            ],
            [
                'user_id' => 4,
                'jenis_surat_id' => 5,
                'kode_pengajuan' => 'PS-2026-0003',
                'status' => 'pending',
                'catatan_admin' => 'Menunggu persetujuan',
                'tanggal_pengajuan' => '2026-06-25',
                'tanggal_selesai' => null,
            ],
            [
                'user_id' => 5,
                'jenis_surat_id' => 4,
                'kode_pengajuan' => 'PS-2026-0004',
                'status' => 'selesai',
                'catatan_admin' => 'Surat siap diambil',
                'tanggal_pengajuan' => '2026-06-18',
                'tanggal_selesai' => '2026-06-23',
            ],
            [
                'user_id' => 6,
                'jenis_surat_id' => 3,
                'kode_pengajuan' => 'PS-2026-0005',
                'status' => 'diproses',
                'catatan_admin' => 'Dalam tahap pengecekan dokumen',
                'tanggal_pengajuan' => '2026-06-24',
                'tanggal_selesai' => null,
            ],
            [
                'user_id' => 7,
                'jenis_surat_id' => 6,
                'kode_pengajuan' => 'PS-2026-0006',
                'status' => 'selesai',
                'catatan_admin' => 'Surat telah diserahkan',
                'tanggal_pengajuan' => '2026-06-20',
                'tanggal_selesai' => '2026-06-26',
            ],
        ];

        foreach ($pengajuanSurat as $item) {
            PengajuanSurat::create($item);
        }
    }
}
