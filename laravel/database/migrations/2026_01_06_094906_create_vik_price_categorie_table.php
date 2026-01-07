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
        Schema::create('vik_price_categorie', function (Blueprint $table) {
            $table->integer('pric_id')->primary();
            $table->integer('race_id');
            $table->foreign('race_id')->references('race_id')->on('vik_race')->onDelete('cascade');
            $table->integer('pric_amount');
            $table->integer('pric_min_age');
            $table->integer('pric_max_age');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_price_categorie');
    }
};
