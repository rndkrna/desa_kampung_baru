<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_referensi', 50)->unique();
            $table->string('nama', 150)->nullable();
            $table->string('kontak', 50)->nullable();
            $table->string('kategori', 50)->default('Lainnya'); // Infrastruktur, Pelayanan, Kesehatan, Pendidikan, Ekonomi, Sosial, Lainnya
            $table->string('judul', 200);
            $table->longText('isi');
            $table->string('path_lampiran', 255)->nullable();
            $table->enum('status', ['baru', 'ditinjau', 'diproses', 'selesai'])->default('baru');
            $table->text('respon_publik')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['nomor_referensi', 'status', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
