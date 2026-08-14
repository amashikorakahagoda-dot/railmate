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
    Schema::table('alerts', function (Blueprint $table) {
        // alert_type කොලම එක එකතු කිරීම (String එකක් හෝ Enum එකක් විදියට)
        $table->string('alert_type')->default('info'); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            //
        });
    }
};
