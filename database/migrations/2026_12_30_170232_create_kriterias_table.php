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
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();         // C1 - C6
            $table->string('nama');                      // Nama kriteria
            $table->string('kolom_db');                  // Mapping ke kolom tabel motorcycles
            $table->enum('tipe', ['cost', 'benefit']);   // Jenis kriteria
            $table->decimal('bobot', 5, 2);              // Bobot dalam % (misal: 25.00)
            $table->string('satuan', 20)->nullable();    // Juta Rp, km/L, cc, HP, kg, Skor
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
