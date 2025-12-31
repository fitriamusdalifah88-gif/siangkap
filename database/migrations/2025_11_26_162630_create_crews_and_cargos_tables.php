<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Crew
        Schema::create('crews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arrival_id')->constrained('arrivals')->onDelete('cascade');
            $table->string('full_name');
            $table->string('rank'); // Jabatan (Captain, Chief Officer, etc)
            $table->string('nationality');
            $table->string('passport_number');
            $table->timestamps();
        });

        // Tabel Cargo
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arrival_id')->constrained('arrivals')->onDelete('cascade');
            $table->string('description'); // Jenis muatan
            $table->decimal('quantity', 10, 2); // Jumlah
            $table->string('unit'); // Satuan (Ton/Container/Box)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargos');
        Schema::dropIfExists('crews');
    }
};
