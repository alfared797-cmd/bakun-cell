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
        Schema::table('services', function (Blueprint $table) {
            // Tambahkan kolom warranty_id sebagai foreign key
            $table->foreignId('warranty_id')->nullable()->constrained('warranties')->onDelete('set null');
            
            // Tambahkan kolom untuk tracking warranty
            $table->timestamp('warranty_expiry')->nullable();
            $table->string('kategori_kerusakan')->nullable()->default('ringan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['warranty_id']);
            $table->dropColumn(['warranty_id', 'warranty_expiry', 'kategori_kerusakan']);
        });
    }
};
