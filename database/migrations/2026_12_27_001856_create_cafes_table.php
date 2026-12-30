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
    Schema::create('cafes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('location_id')->constrained()->onDelete('restrict');
        $table->string('name');
        $table->string('image')->nullable();
        $table->string('street');
        $table->string('landmark');
        $table->enum('power_source', ['generator', 'solar', 'both', 'none'])->default('solar');
        $table->string('power_hours');
        $table->boolean('has_private_rooms')->default(false);
        $table->string('whatsapp')->nullable();
        $table->enum('status', ['pending', 'approved', 'hidden', 'rejected'])->default('pending');
        $table->text('rejection_reason')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafes');
    }
};
