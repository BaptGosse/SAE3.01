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
        Schema::table('vik_user', function (Blueprint $table) {
            // Changer user_phone de integer à string
            $table->string('user_phone', 20)->nullable()->change();

            // Ajouter les champs d'adresse
            $table->string('user_address', 255)->nullable()->after('user_phone');
            $table->string('user_city', 100)->nullable()->after('user_address');
            $table->string('user_postal_code', 20)->nullable()->after('user_city');
            $table->string('user_country', 100)->nullable()->default('France')->after('user_postal_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vik_user', function (Blueprint $table) {
            // Retirer les champs d'adresse
            $table->dropColumn(['user_address', 'user_city', 'user_postal_code', 'user_country']);

            // Remettre user_phone en integer
            $table->integer('user_phone')->nullable()->change();
        });
    }
};
