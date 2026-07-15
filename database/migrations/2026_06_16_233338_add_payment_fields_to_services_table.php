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
            $table->string('pilihan_pembayaran_awal')->nullable()->after('persetujuan_biaya');
            $table->decimal('nominal_pembayaran_awal', 12, 2)->default(0)->after('pilihan_pembayaran_awal');
            $table->decimal('dp_dibayar', 12, 2)->default(0)->after('nominal_pembayaran_awal');
            $table->string('bukti_pembayaran_awal')->nullable()->after('dp_dibayar');
            $table->string('status_pembayaran_awal')->default('belum_dibayar')->after('bukti_pembayaran_awal');
            $table->string('catatan_penolakan_awal')->nullable()->after('status_pembayaran_awal');
            
            $table->string('metode_pelunasan')->nullable()->after('catatan_penolakan_awal');
            $table->string('bukti_pembayaran_akhir')->nullable()->after('metode_pelunasan');
            $table->string('status_pembayaran_akhir')->default('belum_dibayar')->after('bukti_pembayaran_akhir');
            $table->string('catatan_penolakan_akhir')->nullable()->after('status_pembayaran_akhir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'pilihan_pembayaran_awal',
                'nominal_pembayaran_awal',
                'dp_dibayar',
                'bukti_pembayaran_awal',
                'status_pembayaran_awal',
                'catatan_penolakan_awal',
                'metode_pelunasan',
                'bukti_pembayaran_akhir',
                'status_pembayaran_akhir',
                'catatan_penolakan_akhir',
            ]);
        });
    }
};
