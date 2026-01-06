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
            $table->string('user_id', 32)->primary();
            $table->string('user_password', 32);
            $table->string('user_name', 32);
            $table->string('user_firstname', 32);
            $table->date('user_birth_date');
            $table->integer('user_phone');
            $table->string('user_email', 32)->unique();
            $table->string('user_medical_doc_path', 32)->nullable();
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
