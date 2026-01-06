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
            $table->id('race_id');
            $table->foreignId('raid_id')->constrained('vik_raid', 'raid_id')->onDelete('cascade');
            $table->foreignId('race_type_id')->constrained('vik_race_type', 'race_id')->onDelete('cascade');
            $table->string('user_id', 20);
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->string('race_name', 200);
            $table->dateTime('race_start_timestamp');
            $table->dateTime('race_end_timestamp');
            $table->decimal('race_distance_km', 10, 2);
            $table->integer('race_max_runners');
            $table->string('race_difficulty_level', 100);
            $table->decimal('race_price_solo', 10, 2);
            $table->string('race_locality', 200);
            $table->boolean('race_has_meal');
            $table->integer('race_min_age');
            $table->integer('race_max_age');
            $table->integer('race_legal_min_age');
            $table->integer('race_nb_checkpoints');
            $table->integer('race_max_team_size');
            $table->integer('race_nb_laps');
            $table->decimal('race_price_meal', 10, 2)->nullable();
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
