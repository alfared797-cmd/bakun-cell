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
        Schema::create('warranties', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_garansi')->unique(); // e.g., 'Ringan', 'Sedang', 'Berat'
            $table->text('deskripsi_garansi')->nullable(); // Keterangan garansi
            $table->integer('masa_berlaku_hari'); // Masa berlaku dalam hari
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
