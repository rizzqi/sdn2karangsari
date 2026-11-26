<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $berita = ['Berita Sekolah', 'Kegiatan', 'Prestasi', 'Pengumuman', 'Artikel'];
        foreach ($berita as $name) {
            Category::create(['name' => $name, 'slug' => \Illuminate\Support\Str::slug($name), 'type' => 'berita']);
        }

        $galeri = ['Kegiatan Sekolah', 'Upacara', 'Wisuda'];
        foreach ($galeri as $name) {
            Category::create(['name' => $name, 'slug' => \Illuminate\Support\Str::slug($name), 'type' => 'galeri']);
        }
    }
}
