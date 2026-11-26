<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? 1,
            'category_id' => Category::where('type', 'berita')->inRandomOrder()->first()?->id ?? 1,
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'content' => fake()->paragraphs(5, true),
            'is_published' => fake()->boolean(80),
            'published_at' => fake()->dateTimeBetween('-3 months', 'now'),
            'views' => fake()->numberBetween(0, 500),
        ];
    }
}
