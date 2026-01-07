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
        Schema::create('vik_raid', function (Blueprint $table) {
            $table->integer('raid_id')->primary();
            $table->string('user_id', 32);
            $table->integer('club_id');
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->foreign('club_id')->references('club_id')->on('vik_club')->onDelete('cascade');
            $table->string('raid_name', 32);
            $table->dateTime('raid_start_insc');
            $table->dateTime('raid_end_insc');
            $table->dateTime('raid_start');
            $table->dateTime('raid_end');
            $table->string('raid_contact_info', 64);
            $table->string('raid_website', 255)->nullable();
            $table->string('raid_address', 64)->nullable();
            $table->string('raid_image', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_raid');
    }
};
