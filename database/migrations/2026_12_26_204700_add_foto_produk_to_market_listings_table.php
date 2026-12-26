<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_listings', function (Blueprint $table) {
            if (!Schema::hasColumn('market_listings', 'foto_produk')) {
                $table->string('foto_produk', 255)->nullable()->after('foto_usaha');
            }
        });
    }

    public function down(): void
    {
        Schema::table('market_listings', function (Blueprint $table) {
            if (Schema::hasColumn('market_listings', 'foto_produk')) {
                $table->dropColumn('foto_produk');
            }
        });
    }
};
