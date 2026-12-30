<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('cafe_internet_plans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cafe_id')->constrained()->onDelete('cascade');
        $table->string('speed_label');
        $table->decimal('price', 8, 2);
        $table->string('duration');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafe_internet_plans');
    }
};
