<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $judul = $this->faker->sentence(5, false);
        return [
            'news_category_id' => NewsCategory::factory(),
            'user_id'          => null,
            'judul'            => rtrim($judul, '.'),
            'slug'             => Str::slug($judul) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'ringkasan'        => $this->faker->paragraph(),
            'isi'              => $this->faker->paragraphs(5, true),
            'foto_utama'       => null,
            'views'            => $this->faker->numberBetween(0, 500),
            'status'           => 'draft',
            'published_at'     => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status'       => 'published',
            'published_at' => now()->subDays(rand(1, 30)),
        ]);
    }
}
