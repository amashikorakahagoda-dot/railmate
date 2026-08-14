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
        // train_id කොලම එක එකතු කිරීම
        $table->unsignedBigInteger('train_id')->nullable();
        
        // ඔබට trains ටේබල් එකත් එක්ක Foreign Key එකක් විදියට සම්බන්ධ කරන්න ඕනේ නම්:
        // $table->foreign('train_id')->references('id')->on('trains')->onDelete('set null');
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
