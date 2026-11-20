<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_listings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha', 150);
            $table->string('nama_pemilik', 150)->nullable();
            $table->string('kategori', 50)->default('Produk'); // Kuliner, Kerajinan, Pertanian, Jasa, Fashion, Lainnya
            $table->text('deskripsi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('harga_info', 100)->nullable();
            $table->string('kontak_wa', 50);
            $table->text('alamat')->nullable();
            $table->boolean('is_published')->default(false); // Moderasi admin
            $table->text('moderasi_catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_published', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_listings');
    }
};
