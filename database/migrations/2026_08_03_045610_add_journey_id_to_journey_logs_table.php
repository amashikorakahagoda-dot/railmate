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
    Schema::table('journey_logs', function (Blueprint $table) {
        // journey_id කොලම එක එකතු කිරීම
        $table->foreignId('journey_id')->constrained('journeys')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('journey_logs', function (Blueprint $table) {
        $table->dropForeign(['journey_id']);
        $table->dropColumn('journey_id');
    });
}
};
