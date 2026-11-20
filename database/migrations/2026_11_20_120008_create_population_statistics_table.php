<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('population_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 20)->unique(); // e.g. "2026-11"
            $table->unsignedInteger('total_penduduk')->default(0);
            $table->unsignedInteger('total_kk')->default(0);
            $table->unsignedInteger('laki_laki')->default(0);
            $table->unsignedInteger('perempuan')->default(0);
            $table->json('data_usia')->nullable(); // [{"label": "0-4 tahun", "jumlah": 120}, ...]
            $table->json('data_pendidikan')->nullable(); // [{"label": "SD", "jumlah": 300}, ...]
            $table->json('data_pekerjaan')->nullable(); // [{"label": "Petani", "jumlah": 450}, ...]
            $table->json('data_agama')->nullable(); // [{"label": "Islam", "jumlah": ...}]
            $table->string('sumber_data', 150)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('population_statistics');
    }
};
