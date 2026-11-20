<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_request_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained('service_requests')->cascadeOnDelete();
            $table->string('nama_asli', 255);
            $table->string('path_privat', 255); // Tersimpan di storage privat, diakses via controller
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('ukuran_byte')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_files');
    }
};
