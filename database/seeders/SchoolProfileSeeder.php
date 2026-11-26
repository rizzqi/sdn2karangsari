<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::create([
            'name' => 'SDN 2 Karangsari',
            'npsn' => '20334567',
            'address' => 'Jl. Karangsari No. 1, Kecamatan Karangsari, Kabupaten Karanganyar, Jawa Tengah',
            'phone' => '(0271) 123456',
            'email' => 'sdn2karangsari@gmail.com',
            'vision' => 'Terwujudnya peserta didik yang cerdas, berkarakter, dan berdaya saing tinggi berdasarkan iman dan taqwa.',
            'mission' => "1. Melaksanakan proses pembelajaran yang menyenangkan dan berkualitas.\n2. Mengembangkan potensi peserta didik secara optimal.\n3. Menanamkan nilai-nilai karakter religius, nasionalis, mandiri, gotong royong, dan integritas.\n4. Meningkatkan kompetensi guru dan tenaga kependidikan.\n5. Menjalin kerjasama yang harmonis dengan orang tua dan masyarakat.",
            'history' => 'SDN 2 Karangsari didirikan pada tahun 1985 dan telah melayani pendidikan dasar bagi anak-anak di sekitar Kecamatan Karangsari. Sekolah ini telah mengalami berbagai perkembangan dan pembaruan fasilitas untuk mendukung proses pembelajaran yang optimal.',
            'principal_name' => 'Ibu Sri Mulyani, S.Pd.',
            'accreditation' => 'A',
        ]);
    }
}
