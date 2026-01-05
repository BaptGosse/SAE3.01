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
        Schema::table('users', function (Blueprint $table) {
            // Ajouter lastname si elle n'existe pas
            if (! Schema::hasColumn('users', 'lastname')) {
                $table->string('lastname')->nullable()->after('id');
            }

            // Ajouter les nouveaux champs s'ils n'existent pas
            if (! Schema::hasColumn('users', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('firstname');
            }

            if (! Schema::hasColumn('users', 'phone_country_code')) {
                $table->string('phone_country_code', 5)->default('+33')->after('firstname');
            }

            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('phone_country_code');
            }

            if (! Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('users', 'medical_doc_path')) {
                $table->string('medical_doc_path')->nullable()->after('address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'lastname',
                'birth_date',
                'phone',
                'phone_country_code',
                'address',
                'medical_doc_path',
            ]);

            $table->renameColumn('firstname', 'name');
        });
    }
};
