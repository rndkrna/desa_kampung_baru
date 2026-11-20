<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa', 100)->default('Desa Kampung Baru');
            $table->string('kecamatan', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('foto_kantor', 255)->nullable();
            $table->longText('sejarah')->nullable();
            $table->longText('visi')->nullable();
            $table->longText('misi')->nullable();
            $table->longText('kondisi_geografis')->nullable();
            $table->longText('potensi_desa')->nullable();
            $table->longText('program_kerja')->nullable();
            $table->string('nama_kades', 150)->nullable();
            $table->string('foto_kades', 255)->nullable();
            $table->longText('sambutan_kades')->nullable();
            $table->text('alamat_kantor')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('jam_pelayanan', 150)->nullable();
            $table->decimal('latitude', 10, 7)->default(-6.2000000);
            $table->decimal('longitude', 10, 7)->default(106.8000000);
            $table->integer('zoom_level')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};
