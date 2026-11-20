<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan', 150);
            $table->string('slug', 160)->unique();
            $table->text('deskripsi')->nullable();
            $table->longText('persyaratan')->nullable();
            $table->unsignedSmallInteger('estimasi_hari')->default(1);
            $table->string('biaya', 50)->default('Gratis');
            $table->boolean('is_online')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'is_online']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
