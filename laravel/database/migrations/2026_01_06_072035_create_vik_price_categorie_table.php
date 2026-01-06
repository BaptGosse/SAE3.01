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
            $table->id('price_categorie_id');
            $table->foreignId('race_id')->constrained('vik_race', 'race_id')->onDelete('cascade');
            $table->decimal('price', 10, 2);
            $table->integer('min_age');
            $table->integer('max_age');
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
