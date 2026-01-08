<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            // Ajout des deux colonnes de prix
            // On utilise decimal(8, 2) pour stocker des prix (ex: 12.50)
            $table->decimal('race_price_minor', 8, 2)->nullable()->default(0)->after('race_difficulty');
            $table->decimal('race_price_adult', 8, 2)->nullable()->default(0)->after('race_price_minor');
        });
    }

    public function down(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            $table->dropColumn(['race_price_minor', 'race_price_adult']);
        });
    }
};