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
            $table->integer('team_id')->primary();
            $table->integer('race_id');
            $table->string('user_id', 32);
            $table->foreign('race_id')->references('race_id')->on('vik_race')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->string('team_name', 32);
            $table->string('team_image', 255)->nullable();
            $table->integer('team_bib_number');
            $table->decimal('team_is_paid', 13, 2);
            $table->integer('team_total_time')->nullable();
            $table->integer('team_total_point')->nullable();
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
