<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    public function definition(): array
    {
        $nama = $this->faker->sentence(3, false);
        return [
            'nama_album'  => rtrim($nama, '.'),
            'slug'        => Str::slug($nama) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'deskripsi'   => $this->faker->sentence(),
            'is_published'=> true,
        ];
    }
}
