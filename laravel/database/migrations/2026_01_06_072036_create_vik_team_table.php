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
        Schema::create('vik_team', function (Blueprint $table) {
            $table->id('team_id');
            $table->foreignId('race_id')->constrained('vik_race', 'race_id')->onDelete('cascade');
            $table->string('user_id', 20);
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->string('team_name', 200);
            $table->string('team_logo', 255)->nullable();
            $table->integer('team_dossard');
            $table->decimal('team_payment', 10, 2);
            $table->integer('team_rank')->nullable();
            $table->integer('team_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_team');
    }
};
