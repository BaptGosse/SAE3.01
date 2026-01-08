<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            // On ajoute la colonne race_type, nullable ou avec une valeur par défaut
            $table->string('race_type', 20)->default('Loisir')->after('race_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            $table->dropColumn('race_type');
        });
    }
};