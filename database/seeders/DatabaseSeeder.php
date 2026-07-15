<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JenisSuratSeeder::class,
            SyaratSuratSeeder::class,
            PengajuanSuratSeeder::class,
            PengaduanSeeder::class,
            AnggaranSeeder::class,
            PerangkatDesaSeeder::class,
            VisiMisiSeeder::class,
            BeritaSeeder::class,
            GaleriSeeder::class,
            UmkmSeeder::class,
        ]);
    }
}