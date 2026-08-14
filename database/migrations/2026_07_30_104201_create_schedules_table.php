<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('route_id');
            $table->unsignedBigInteger('train_id');
            $table->string('day_of_week');
            $table->time('departure_time');
            $table->time('arrival_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Foreign Keys (ඔබට අවශ්‍ය නම් පමණක්)
            // $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
            // $table->foreign('train_id')->references('id')->on('trains')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};