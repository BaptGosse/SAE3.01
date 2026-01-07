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
        Schema::create('vik_participates_in', function (Blueprint $table) {
            $table->integer('team_id');
            $table->string('user_id', 32);
            $table->foreign('team_id')->references('team_id')->on('vik_team')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->primary(['team_id', 'user_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_participates_in');
    }
};
