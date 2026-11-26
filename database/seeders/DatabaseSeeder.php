<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Teacher;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            PpdbWaveSeeder::class,
            PpdbDocumentTypeSeeder::class,
            SchoolProfileSeeder::class,
            SettingSeeder::class,
            LegalDocumentSeeder::class,
            CurriculumSeeder::class,
            ExtracurricularSeeder::class,
            ClassRoomSeeder::class,
            StudentSeeder::class,
            SchoolProgramSeeder::class,
            SchoolFinanceSeeder::class,
        ]);

        Teacher::factory()->count(10)->create();
        Facility::factory()->count(8)->create();
        Article::factory()->count(20)->create();

        Gallery::factory()->count(5)->create();
        GalleryPhoto::factory()->count(25)->create();
    }
}
