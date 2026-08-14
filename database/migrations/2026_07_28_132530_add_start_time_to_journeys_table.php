<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('journeys', function (Blueprint $table) {
        // start_time කොලම එක එකතු කිරීම (Time හෝ DateTime විදියට)
        $table->time('start_time')->nullable(); 
        // හෝ ඔබට දිනය සහ වේලාව ඕන නම්:
        // $table->dateTime('start_time')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journeys', function (Blueprint $table) {
            //
        });
    }
};
