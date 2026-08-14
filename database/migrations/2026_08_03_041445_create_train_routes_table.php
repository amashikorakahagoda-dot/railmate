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
    Schema::create('train_routes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('train_id')->constrained()->onDelete('cascade');
        $table->foreignId('station_id')->constrained()->onDelete('cascade');
        $table->integer('order')->default(0); // station එක හමුවන පිළිවෙල (1, 2, 3...)
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('train_routes');
    }
};
