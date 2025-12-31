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
        Schema::create('arrivals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang input
            
            // Data Kapal & Kedatangan (UC-02)
            $table->string('ship_name');
            $table->string('call_sign')->nullable(); // Kode panggil kapal
            $table->string('flag'); // Bendera
            $table->integer('grt'); // Gross Tonnage
            $table->string('origin_port'); // Asal
            $table->string('destination_port'); // Tujuan
            $table->dateTime('eta'); // Estimated Time of Arrival
            
            // Dokumen & Verifikasi (UC-03)
            $table->string('nor_file_path')->nullable(); // Lokasi file PDF/JPG
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('admin_comment')->nullable(); // Catatan jika direject
            
            $table->timestamps(); // Created at & Updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrivals');
    }
};
