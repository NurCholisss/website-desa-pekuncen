<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Surat Pengantar SKCK
        JenisSurat::create([
            'nama_surat' => 'Surat Pengantar SKCK',
            'deskripsi' => 'Surat pengantar untuk pembuatan Surat Keterangan Catatan Kepolisian (SKCK)',
        ]);

        // 2. Surat Keterangan Usaha
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Usaha',
            'deskripsi' => 'Surat keterangan untuk keperluan usaha/wirausaha',
        ]);

        // 3. Surat Keterangan Ahli Waris
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Ahli Waris',
            'deskripsi' => 'Surat keterangan untuk menetapkan ahli waris dari seseorang yang meninggal',
        ]);

        // 4. Surat Keterangan Domisili
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Domisili',
            'deskripsi' => 'Surat keterangan tempat tinggal untuk keperluan administrasi',
        ]);

        // 5. Surat Keterangan Tidak Mampu (SKTM)
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'deskripsi' => 'Surat keterangan untuk warga tidak mampu untuk keperluan bantuan sosial, beasiswa, dll',
        ]);

        // 6. Surat Pengantar Nikah
        JenisSurat::create([
            'nama_surat' => 'Surat Pengantar Nikah',
            'deskripsi' => 'Surat pengantar untuk keperluan pernikahan di KUA',
        ]);

        // 7. Surat Keterangan Kelahiran / Akta Kelahiran
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Kelahiran',
            'deskripsi' => 'Surat keterangan untuk pembuatan Akta Kelahiran',
        ]);

        // 8. Surat Keterangan Kematian / Akta Kematian
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Kematian',
            'deskripsi' => 'Surat keterangan untuk pembuatan Akta Kematian',
        ]);

        // 9. Surat Keterangan Berkelakuan Baik
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Berkelakuan Baik',
            'deskripsi' => 'Surat keterangan untuk keperluan melamar pekerjaan atau administrasi lainnya',
        ]);

        // 10. Surat Pengantar KK (Kartu Keluarga)
        JenisSurat::create([
            'nama_surat' => 'Surat Pengantar Pembuatan KK',
            'deskripsi' => 'Surat pengantar untuk pembuatan Kartu Keluarga baru atau perubahan',
        ]);
    }
}