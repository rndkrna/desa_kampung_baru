<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('jabatan', 100); // Kepala Desa, Sekretaris Desa, Kaur, BPD, LPM, dll
            $table->string('kategori', 50)->default('perangkat'); // perangkat, bpd, lpm, pkk, rtrw
            $table->string('foto', 255)->nullable();
            $table->string('nip', 50)->nullable();
            $table->string('periode_mulai', 10)->nullable();
            $table->string('periode_selesai', 10)->nullable();
            $table->integer('urutan_tampil')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['kategori', 'is_active', 'urutan_tampil']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
