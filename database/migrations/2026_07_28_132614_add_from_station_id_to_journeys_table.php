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
        // from_station_id කොලම එක එකතු කිරීම
        $table->unsignedBigInteger('from_station_id')->nullable();
        
        // ඔබට stations ටේබල් එකත් එක්ක Foreign Key එකක් විදියට සම්බන්ධ කරන්න ඕනේ නම්:
        // $table->foreign('from_station_id')->references('id')->on('stations')->onDelete('set null');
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
