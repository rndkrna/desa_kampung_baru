<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun_anggaran')->unique();
            $table->decimal('total_pendapatan', 16, 2)->default(0);
            $table->decimal('total_belanja', 16, 2)->default(0);
            $table->decimal('pembiayaan', 16, 2)->default(0);
            $table->decimal('realisasi_persen', 5, 2)->default(0); // e.g. 85.50
            $table->string('file_pdf', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_reports');
    }
};
