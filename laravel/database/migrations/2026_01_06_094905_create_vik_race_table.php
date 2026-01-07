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
        Schema::create('vik_race', function (Blueprint $table) {
            $table->integer('race_id')->primary();
            $table->integer('raid_id');
            $table->integer('race_id_vik_allocate');
            $table->string('user_id', 32);
            $table->foreign('raid_id')->references('raid_id')->on('vik_raid')->onDelete('cascade');
            $table->foreign('race_id_vik_allocate')->references('race_id')->on('vik_race_type')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->string('race_name', 32);
            $table->dateTime('race_start');
            $table->dateTime('race_end');
            $table->integer('race_min_participant');
            $table->integer('race_max_participant');
            $table->string('race_difficulty', 255);
            $table->decimal('race_licprice', 5, 2);
            $table->string('race_address', 64);
            $table->boolean('race_puce');
            $table->integer('race_min_age');
            $table->integer('race_limit_age');
            $table->integer('race_major_age');
            $table->integer('race_min_team')->nullable();
            $table->integer('race_max_team')->nullable();
            $table->integer('race_max_participant_team')->nullable();
            $table->decimal('race_meal_price', 13, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_race');
    }
};
