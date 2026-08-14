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
    Schema::create('journey_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('journey_id')->constrained('journeys')->onDelete('cascade'); // මේක තමයි වැදගත්ම කොටස
        $table->foreignId('station_id')->nullable()->constrained('stations')->onDelete('set null');
        $table->integer('current_station_order')->nullable();
        $table->integer('next_station_order')->nullable();
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->decimal('speed', 8, 2)->nullable();
        $table->decimal('distance_remaining', 8, 2)->nullable();
        $table->string('alert_type')->nullable();
        $table->boolean('notification_sent')->default(false);
        $table->string('current_station_name')->nullable(); // මෙතන ඔබේ DB එකේ තියෙන නම අනුව වෙනස් කරගන්න
        $table->timestamp('logged_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journey_logs');
    }
};
