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
        // feedback_type කොලම එක එකතු කිරීම (String එකක් හෝ Enum එකක් විදියට)
        $table->string('feedback_type')->default('general'); 
        // හෝ nullable විදියට තියන්න ඕනේ නම්:
        // $table->string('feedback_type')->nullable();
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
