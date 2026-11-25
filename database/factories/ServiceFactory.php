<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $nama = $this->faker->unique()->words(3, true);
        return [
            'nama_layanan'  => ucwords($nama),
            'slug'          => Str::slug($nama) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'deskripsi'     => $this->faker->sentence(),
            'persyaratan'   => "KTP asli\nKartu Keluarga\nSurat pengantar RT",
            'is_active'     => true,
            'is_online'     => false,
        ];
    }
}
