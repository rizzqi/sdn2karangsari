<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    public function definition(): array
    {
        $titles = [
            'Upacara Bendera Senin',
            'Lomba Kreativitas Siswa',
            'Hari Kartini',
            'Field Trip ke Museum',
            'Pentas Seni Akhir Tahun',
            'Lomba Matematika',
            'Kunjungan Perpustakaan',
            'Olimpiade Olahraga',
            'Peringatan Hari Pendidikan',
            'Kegiatan Pramuka',
        ];

        $title = $titles[array_rand($titles)] . ' ' . fake()->year();

        return [
            'category_id' => Category::where('type', 'galeri')->inRandomOrder()->first()?->id ?? 1,
            'title' => $title,
            'description' => fake()->paragraph(),
        ];
    }
}
