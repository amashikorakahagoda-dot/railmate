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
    Schema::create('alerts', function (Blueprint $table) {
        $table->id(); // Auto-increment ID එක
        $table->string('title'); // Alert එකේ සිරස්තලය
        $table->text('message'); // Alert එකේ පණිවිඩය
        $table->string('type')->default('info'); // Alert වර්ගය (info, warning, danger වගේ)
        $table->string('status')->default('active'); // Alert එකේ තත්වය
        $table->timestamps(); // created_at සහ updated_at කොලම් ස්වයංක්‍රීයව හදයි
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
