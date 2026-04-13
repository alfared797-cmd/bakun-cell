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
            $table->string('metode_pengiriman')->default('antar_langsung')->after('keluhan_utama');
            $table->text('alamat_pickup')->nullable()->after('metode_pengiriman');
            $table->string('latitude')->nullable()->after('alamat_pickup');
            $table->string('longitude')->nullable()->after('latitude');
            $table->string('foto_perangkat')->nullable()->after('longitude');
            $table->enum('persetujuan_biaya', ['pending', 'setuju', 'tolak'])->default('pending')->after('total_biaya');
            $table->integer('rating')->nullable()->after('persetujuan_biaya');
            $table->text('ulasan')->nullable()->after('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pengiriman',
                'alamat_pickup',
                'latitude',
                'longitude',
                'foto_perangkat',
                'persetujuan_biaya',
                'rating',
                'ulasan'
            ]);
        });
    }
};
