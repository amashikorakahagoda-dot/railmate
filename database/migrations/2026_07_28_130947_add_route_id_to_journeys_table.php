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
        // route_id කොලම එක එකතු කිරීම (Unsigned Big Integer විදියට)
        $table->unsignedBigInteger('route_id')->nullable(); // nullable කියන්නේ මුලදී හිස්ව තියාගන්න පුළුවන් කියන එක
        
        // ඔබට routes කියන ටේබල් එකක් තියෙනවා නම් Foreign Key එකක් විදියට මෙහෙම අමතන්න පුළුවන්:
        // $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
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
