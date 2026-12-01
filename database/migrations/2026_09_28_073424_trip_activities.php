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
         Schema::create('trip_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id')->constrained('grup')->cascadeOnDelete();
            $table->date('activity_date');
            $table->time('activity_time');
            $table->string('activity');
            $table->timestamps();

            $table->unique(['grup_id', 'activity_date', 'activity_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::dropIfExists('trip_activities');
    }
};
