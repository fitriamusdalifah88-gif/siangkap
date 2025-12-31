<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arrival_id')->constrained('arrivals')->onDelete('cascade');
            
            $table->string('activity_name'); // Misal: 'Berthing', 'Stevedoring', 'Departure'
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->text('remarks')->nullable(); // Keterangan tambahan
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
