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
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();              // A1 - A108
            $table->string('alternatif');                       // Nama motor
            $table->string('merek', 50);                        // Honda, Yamaha, dll
            $table->year('tahun')->default(2025);
            $table->string('kategori', 50);                     // Scooter, Sport, dll
            $table->string('klasifikasi_komuter');              // Matic / Scooter (CVT), dll
            $table->decimal('harga_otr', 8, 2);                 // C1: Harga OTR (Juta) - Cost
            $table->decimal('konsumsi_bbm', 6, 2);              // C2: Konsumsi BBM (km/L) - Benefit
            $table->decimal('kapasitas_mesin', 6, 1);           // C3: Kapasitas Mesin (cc) - Benefit
            $table->decimal('tenaga', 6, 2);                    // C4: Tenaga (HP) - Benefit
            $table->decimal('berat', 6, 1);                     // C5: Berat (kg) - Cost
            $table->unsignedTinyInteger('kesesuaian_kategori'); // C6: Skor Kategori (1-5) - Benefit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
