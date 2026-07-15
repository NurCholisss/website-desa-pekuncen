<?php

namespace Database\Seeders;

use App\Models\PerangkatDesa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerangkatDesaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Kepala Desa
            ['nama' => 'Laidi, S.Pd.', 'jabatan' => 'Kepala Desa Pekuncen', 'kontak' => null, 'kategori' => 'kepala_desa', 'urutan' => 1],
            
            // Sekretaris Desa
            ['nama' => 'Suprapto, S.Kom.', 'jabatan' => 'Sekretaris Desa', 'kontak' => null, 'kategori' => 'sekretaris', 'urutan' => 2],
            
            // Kepala Urusan
            ['nama' => 'Eko Hary Setiawan, S.E.', 'jabatan' => 'Kepala Urusan Keuangan', 'kontak' => null, 'kategori' => 'kaur', 'urutan' => 3],
            ['nama' => 'Lantik Pratiwi, S.Pd.', 'jabatan' => 'Kepala Urusan Perencanaan', 'kontak' => null, 'kategori' => 'kaur', 'urutan' => 4],
            ['nama' => 'Epi Nur Pratika, S.Pd.', 'jabatan' => 'Kepala Urusan Tata Usaha & Umum', 'kontak' => null, 'kategori' => 'kaur', 'urutan' => 5],
            
            // Kepala Seksi
            ['nama' => 'Kaisah', 'jabatan' => 'Kepala Seksi Pemerintahan', 'kontak' => null, 'kategori' => 'kasi', 'urutan' => 6],
            ['nama' => 'Sugiyanto', 'jabatan' => 'Kepala Seksi Kesejahteraan', 'kontak' => null, 'kategori' => 'kasi', 'urutan' => 7],
            ['nama' => 'Mifrudin', 'jabatan' => 'Kepala Seksi Pelayanan', 'kontak' => null, 'kategori' => 'kasi', 'urutan' => 8],
            
            // Kepala Dusun
            ['nama' => 'Titis Wahyu Adi, S.E.', 'jabatan' => 'Kepala Dusun Gandaria', 'kontak' => null, 'kategori' => 'kepala_dusun', 'urutan' => 9],
            ['nama' => 'Suparno', 'jabatan' => 'Kepala Dusun Kepungla', 'kontak' => null, 'kategori' => 'kepala_dusun', 'urutan' => 10],
            ['nama' => 'Anisatul Rofiqoh, S.H.', 'jabatan' => 'Kepala Dusun Kubangwungu', 'kontak' => null, 'kategori' => 'kepala_dusun', 'urutan' => 11],
            ['nama' => 'Dwi Lusyi Yani, S.Kom.', 'jabatan' => 'Kepala Dusun Pakuthan', 'kontak' => null, 'kategori' => 'kepala_dusun', 'urutan' => 12],
            
            // Staf
            ['nama' => 'Pujiyono', 'jabatan' => 'Staf Kaur Keuangan', 'kontak' => null, 'kategori' => 'staf', 'urutan' => 13],
            ['nama' => 'Latif Supriyadi', 'jabatan' => 'Staf Kasi Pemerintahan', 'kontak' => null, 'kategori' => 'staf', 'urutan' => 14],
            ['nama' => 'Mahmud', 'jabatan' => 'Staf Kasi Kesejahteraan', 'kontak' => null, 'kategori' => 'staf', 'urutan' => 15],
            ['nama' => 'Sukirman', 'jabatan' => 'Staf Kasi Pelayanan', 'kontak' => null, 'kategori' => 'staf', 'urutan' => 16],
        ];

        foreach ($data as $item) {
            PerangkatDesa::create($item);
        }
    }
}
