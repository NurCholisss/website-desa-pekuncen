<?php

namespace Database\Seeders;

use App\Models\Anggaran;
use Illuminate\Database\Seeder;

class AnggaranSeeder extends Seeder
{
    public function run(): void
    {
        $anggaran = [
            ['file_excel' => 'apbdes/example-2024.xlsx', 'keterangan' => 'Dokumen APBDes 2024'],
            ['file_excel' => 'apbdes/example-2023.xlsx', 'keterangan' => 'Dokumen APBDes 2023'],
            ['file_excel' => 'apbdes/example-2022.xlsx', 'keterangan' => 'Dokumen APBDes 2022'],
            ['file_excel' => 'apbdes/example-2021.xlsx', 'keterangan' => 'Dokumen APBDes 2021'],
            ['file_excel' => 'apbdes/example-2020.xlsx', 'keterangan' => 'Dokumen APBDes 2020 - Revisi'],
            ['file_excel' => 'apbdes/example-2019.xlsx', 'keterangan' => 'Dokumen APBDes 2019'],
            ['file_excel' => 'apbdes/example-2018.xlsx', 'keterangan' => 'Dokumen APBDes 2018 - Final'],
            ['file_excel' => 'apbdes/example-2017.xlsx', 'keterangan' => 'Dokumen APBDes 2017'],
            ['file_excel' => 'apbdes/example-2016.xlsx', 'keterangan' => 'Dokumen APBDes 2016'],
            ['file_excel' => 'apbdes/example-2015.xlsx', 'keterangan' => 'Dokumen APBDes 2015 - Arsip'],
        ];        
        foreach ($anggaran as $item) {
            Anggaran::create($item);
        }
    }
}