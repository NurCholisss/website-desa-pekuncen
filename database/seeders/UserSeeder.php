<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'admin',
            'nik' => '3001001348760023',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Desa Pekuncen',
        ]);

        // Contoh warga
        User::create([
            'name' => 'Warga Test',
            'email' => 'warga@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001464820042',
            'no_hp' => '081298765432',
            'alamat' => 'RT 01 RW 02, Desa Pekuncen',
        ]);

        // Warga tambahan
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001365870145',
            'no_hp' => '082145678901',
            'alamat' => 'RT 02 RW 03, Desa Pekuncen',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001379821456',
            'no_hp' => '082256789012',
            'alamat' => 'RT 03 RW 01, Desa Pekuncen',
        ]);

        User::create([
            'name' => 'Ari Wijaya',
            'email' => 'ari.wijaya@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001382941567',
            'no_hp' => '082367890123',
            'alamat' => 'RT 04 RW 02, Desa Pekuncen',
        ]);

        User::create([
            'name' => 'Ratna Kusuma',
            'email' => 'ratna.kusuma@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001390052678',
            'no_hp' => '082478901234',
            'alamat' => 'RT 05 RW 04, Desa Pekuncen',
        ]);

        User::create([
            'name' => 'Hendra Gunawan',
            'email' => 'hendra.gunawan@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3001001405163789',
            'no_hp' => '082589012345',
            'alamat' => 'RT 06 RW 05, Desa Pekuncen',
        ]);

        User::create([
            'name' => 'Nur Cholis Romadhon',
            'email' => 'cholis@gmail.com',
            'password' => Hash::make('11223344'),
            'role' => 'warga',
            'nik' => '3301061311020002',
            'no_hp' => '0882003101151',
            'alamat' => 'RT 05 RW 05, Kepungla Pekuncen, Kroya',
        ]);
    }
}