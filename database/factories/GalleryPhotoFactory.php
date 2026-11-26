<?php

namespace Database\Factories;

use App\Models\GalleryPhoto;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryPhotoFactory extends Factory
{
    protected $model = GalleryPhoto::class;

    public function definition(): array
    {
        return [
            'gallery_id' => Gallery::inRandomOrder()->first()?->id ?? 1,
            'image_path' => 'galleries/' . fake()->uuid() . '.jpg',
            'caption' => fake()->sentence(4),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
