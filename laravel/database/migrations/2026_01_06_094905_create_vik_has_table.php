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
        Schema::create('vik_has', function (Blueprint $table) {
            $table->integer('role_id');
            $table->string('user_id', 32);
            $table->foreign('role_id')->references('role_id')->on('vik_role')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->primary(['role_id', 'user_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_has');
    }
};
