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
    Schema::table('routes', function (Blueprint $table) {
        $table->unsignedBigInteger('start_station_id')->nullable();
        $table->unsignedBigInteger('end_station_id')->nullable();
        
        // ඔබට Foreign Keys එකතු කරන්න ඕනේ නම්:
        // $table->foreign('start_station_id')->references('id')->on('stations');
        // $table->foreign('end_station_id')->references('id')->on('stations');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            //
        });
    }
};
