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
        Schema::create('vik_user', function (Blueprint $table) {
            $table->string('user_id', 20)->primary();
            $table->string('user_pwd');
            $table->string('user_lastname', 100);
            $table->string('user_firstname', 100);
            $table->date('user_birthdate');
            $table->string('user_phone', 20);
            $table->string('user_email')->unique();
            $table->string('user_medical_certificate', 255)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_user');
    }
};
