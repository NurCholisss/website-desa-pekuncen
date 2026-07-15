<?php

namespace Database\Seeders;

use App\Models\VisiMisi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisiMisiSeeder extends Seeder
{
    public function run(): void
    {
        VisiMisi::create([
            'user_id' => null,
            'visi' => 'Mewujudkan Pemerintahan Desa Pekuncen yang transparan, jujur dan akuntabel menuju Desa yang Maju, Makmur dan Berkeadilan',
            'misi' => json_encode([
                'Melanjutkan program-program periode lalu yang sesuai dengan kebijakan pemerintah',
                'Mewujudkan pemerintahan desa yang jujur dan berwibawa dengan pengambilan keputusan yang cepat dan tepat',
                'Mengedepankan kejujuran dan musyawarah serta mufakat dalam kehidupan sehari-hari, baik dengan pemerintahan maupun dengan masyarakat desa',
                'Meningkatkan profesionalisme perangkat desa',
                'Meningkatkan sarana dan prasarana desa yang memadai',
                'Meningkatkan kesejahteraan masyarakat untuk mencapai taraf kehidupan yang lebih baik',
            ]),
        ]);
    }
}
