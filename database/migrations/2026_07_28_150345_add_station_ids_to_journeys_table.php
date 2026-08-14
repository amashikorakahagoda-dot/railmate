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
        // මෙතනට කොලම් දෙක එකතු කරන්න
        $table->unsignedBigInteger('boarding_station_id')->nullable();
        $table->unsignedBigInteger('destination_station_id')->nullable();
        
        // ඔබට Foreign Keys එකතු කරන්න ඕනේ නම් (stations ටේබල් එකත් එක්ක):
        // $table->foreign('boarding_station_id')->references('id')->on('stations');
        // $table->foreign('destination_station_id')->references('id')->on('stations');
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
