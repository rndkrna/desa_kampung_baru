<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 50)->unique();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pemohon', 150);
            $table->string('nik', 30)->nullable(); // Tersimpan privat, dilarang tampil publik
            $table->string('nomor_kk', 30)->nullable(); // Tersimpan privat
            $table->string('kontak', 50);
            $table->text('alamat')->nullable();
            $table->text('keperluan')->nullable();
            $table->enum('status', ['diajukan', 'verifikasi', 'diproses', 'perlu_perbaikan', 'selesai', 'ditolak'])->default('diajukan');
            $table->text('catatan_operator')->nullable();
            $table->string('file_surat_selesai', 255)->nullable(); // Surat PDF hasil layanan jika ada
            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['nomor_tiket', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
