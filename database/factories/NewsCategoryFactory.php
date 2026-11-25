<?php

namespace Database\Factories;

use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsCategoryFactory extends Factory
{
    protected $model = NewsCategory::class;

    public function definition(): array
    {
        $nama = $this->faker->unique()->words(2, true);
        return [
            'nama' => ucwords($nama),
            'slug' => Str::slug($nama),
        ];
    }
}
