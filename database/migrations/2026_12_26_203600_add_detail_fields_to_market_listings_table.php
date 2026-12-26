<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_listings', function (Blueprint $table) {
            if (!Schema::hasColumn('market_listings', 'foto_usaha')) {
                $table->string('foto_usaha', 255)->nullable()->after('foto');
            }
            if (!Schema::hasColumn('market_listings', 'info_produk')) {
                $table->text('info_produk')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('market_listings', 'jam_buka')) {
                $table->string('jam_buka', 100)->nullable()->after('alamat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('market_listings', function (Blueprint $table) {
            $columns = array_filter(['foto_usaha', 'info_produk', 'jam_buka'], fn ($col) => Schema::hasColumn('market_listings', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
