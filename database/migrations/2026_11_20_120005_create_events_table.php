<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 200);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('penyelenggara', 100)->nullable();
            $table->string('foto', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['tanggal_mulai', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
