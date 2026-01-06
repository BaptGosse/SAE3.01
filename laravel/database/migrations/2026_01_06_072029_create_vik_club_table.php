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
        Schema::create('vik_club', function (Blueprint $table) {
            $table->id('club_id');
            $table->string('user_id', 20);
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->string('club_name', 200);
            $table->string('club_address', 255);
            $table->string('club_zipcode', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_club');
    }
};
