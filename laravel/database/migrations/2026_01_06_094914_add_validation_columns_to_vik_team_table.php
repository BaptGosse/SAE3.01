<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vik_team', function (Blueprint $table) {
            // Colonnes pour la validation jour J (#13)
            $table->boolean('team_presence_checked')->default(false)->after('team_is_paid');
            $table->boolean('team_documents_verified')->default(false)->after('team_presence_checked');
            $table->boolean('team_payment_verified')->default(false)->after('team_documents_verified');

            // Colonne pour la distribution des dossards (#14)
            $table->boolean('team_bib_distributed')->default(false)->after('team_payment_verified');

            // Modifier team_bib_number pour accepter des chaînes (dossards générés)
            $table->string('team_bib_number', 100)->change();
        });
    }

    public function down(): void
    {
        Schema::table('vik_team', function (Blueprint $table) {
            $table->dropColumn([
                'team_presence_checked',
                'team_documents_verified',
                'team_payment_verified',
                'team_bib_distributed',
            ]);

            // Revenir à INTEGER pour team_bib_number
            $table->integer('team_bib_number')->change();
        });
    }
};
