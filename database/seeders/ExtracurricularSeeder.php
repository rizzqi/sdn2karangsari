<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use Illuminate\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $extracurriculars = [
            [
                'name' => 'Pramuka',
                'description' => 'Kegiatan kepramukaan untuk membentuk karakter disiplin, kerja sama, dan kepemimpinan siswa.',
                'schedule' => 'Sabtu, 07.00 - 09.00',
                'coach' => 'Bapak Ahmad Fauzi, S.Pd.',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Olahraga Sepak Bola',
                'description' => 'Latihan sepak bola untuk mengembangkan bakat dan sportivitas siswa.',
                'schedule' => 'Selasa & Kamis, 15.00 - 16.30',
                'coach' => 'Bapak Rudi Hartono',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Seni Tari',
                'description' => 'Pembelajaran tari tradisional untuk melestarikan budaya Indonesia.',
                'schedule' => 'Rabu, 14.00 - 15.30',
                'coach' => 'Ibu Dewi Sartika, S.Pd.',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Robotik',
                'description' => 'Ekskul robotik untuk mengembangkan keterampilan STEM dan pemrograman dasar.',
                'schedule' => 'Jumat, 14.00 - 16.00',
                'coach' => 'Bapak Toni Setiawan',
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Menggambar & Mewarnai',
                'description' => 'Kegiatan seni rupa untuk mengasah kreativitas dan ekspresi visual siswa.',
                'schedule' => 'Kamis, 14.00 - 15.30',
                'coach' => 'Ibu Ratna Sari',
                'is_published' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($extracurriculars as $data) {
            Extracurricular::create($data);
        }
    }
}
