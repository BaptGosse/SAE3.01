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
            $table->id('raid_id');
            $table->string('user_id', 20);
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            $table->foreignId('race_id')->constrained('vik_race_type', 'race_id')->onDelete('cascade');
            $table->string('raid_name', 200);
            $table->dateTime('raid_start_enrollment');
            $table->dateTime('raid_end_enrollment');
            $table->dateTime('raid_start_timestamp');
            $table->dateTime('raid_end_timestamp');
            $table->string('raid_contact_email');
            $table->string('raid_url', 255)->nullable();
            $table->string('raid_location', 200);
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
