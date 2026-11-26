<?php

namespace Database\Seeders;

use App\Models\Curriculum;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        Curriculum::create([
            'name' => 'Kurikulum Merdeka',
            'description' => 'Kurikulum Merdeka merupakan kurikulum nasional yang diterapkan oleh Kemendikbudristek dengan pendekatan berbasis proyek dan literasi.',
            'content' => "Kurikulum Merdeka diterapkan di SDN 2 Karangsari dengan fokus pada:\n\n1. Pembelajaran Berdiferensiasi\nSesuaikan metode pembelajaran dengan gaya belajar dan kebutuhan masing-masing siswa.\n\n2. Proyek Penguatan Profil Pelajar Pancasila\nSiswa mengikuti proyek-proyek berbasis komunitas untuk menguatkan karakter dan kompetensi abad 21.\n\n3. Asesmen Formatif\nPenilaian berkelanjutan melalui observasi, portofolio, dan refleksi siswa.\n\n4. Literasi dan Numerasi\nProgram literasi membaca dan numerasi dasar diperkuat di setiap jenjang kelas.\n\n5. Muatan Lokal\nPembelajaran tentang kearifan lokal, budaya daerah, dan kelestarian lingkungan.",
            'is_published' => true,
            'sort_order' => 1,
        ]);
    }
}
