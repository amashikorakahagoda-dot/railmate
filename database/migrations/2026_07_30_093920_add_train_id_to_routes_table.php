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
        $table->unsignedBigInteger('train_id')->nullable();
        // Foreign Key එකක් විදියට එකතු කරන්න ඕනේ නම්:
        // $table->foreign('train_id')->references('id')->on('trains');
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
