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
    Schema::table('feedback', function (Blueprint $table) {
        // rating කොලම එක එකතු කිරීම (බොහෝ විට 1 සිට 5 දක්වා අගයක් ගන්න නිසා integer හෝ tinyInteger)
        $table->tinyInteger('rating')->default(5); // Default එක 5ක් විදියට තියන්න පුළුවන්
        // හෝ nullable විදියට තියන්න ඕනේ නම්:
        // $table->tinyInteger('rating')->nullable();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            //
        });
    }
};
