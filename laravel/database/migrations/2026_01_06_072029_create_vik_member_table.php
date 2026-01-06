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
        Schema::create('vik_member', function (Blueprint $table) {
            $table->foreignId('club_id')->constrained('vik_club', 'club_id')->onDelete('cascade');
            $table->string('user_id', 20);
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->bigInteger('license_number');
            $table->primary(['club_id', 'user_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_member');
    }
};
