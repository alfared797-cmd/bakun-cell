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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('teknisi_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('no_referensi')->unique();
            $table->string('jenis_perangkat'); // contoh: iPhone 12, Samsung A51, Laptop Dell
            $table->text('keluhan_utama');
            $table->text('deskripsi_perbaikan')->nullable();
            $table->enum('status', ['pending', 'proses', 'selesai', 'batal'])->default('pending');
            $table->timestamp('tanggal_mulai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->decimal('biaya_jasa', 12, 2);
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->softDeletes();
            $table->timestamps();

            // Index untuk optimasi query
            $table->index('status');
            $table->index('customer_id');
            $table->index('teknisi_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
