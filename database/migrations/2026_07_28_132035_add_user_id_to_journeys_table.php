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
        // user_id කොලම එක එකතු කිරීම
        $table->unsignedBigInteger('user_id')->nullable(); // nullable කියන්නේ හිස් වුණත් වැරදි නැහැ කියන එක
        
        // ඔබට Foreign Key එකක් විදියට සම්බන්ධ කරන්න ඕනේ නම් (users ටේබල් එකත් එක්ක):
        // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
