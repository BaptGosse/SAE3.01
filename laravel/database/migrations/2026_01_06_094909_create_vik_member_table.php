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
            $table->integer('club_id');
            $table->string('user_id', 32);
            $table->foreign('club_id')->references('club_id')->on('vik_club')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->integer('memb_license_number')->nullable();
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
