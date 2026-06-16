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
            $table->string('kategori_kerusakan')->nullable()->default(null)->change();
            $table->decimal('jarak_lokasi', 8, 2)->default(0)->after('latitude');
            $table->decimal('biaya_antar_jemput', 12, 2)->default(0)->after('biaya_jasa');
            $table->decimal('biaya_cek_awal', 12, 2)->default(0)->after('biaya_antar_jemput');
            $table->timestamp('waktu_pickup')->nullable()->after('alamat_pickup');
            $table->timestamp('estimasi_selesai')->nullable()->after('tanggal_mulai');
            $table->timestamp('deadline_perbaikan')->nullable()->after('estimasi_selesai');
            $table->string('keterangan_batal', 255)->nullable()->after('deskripsi_perbaikan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'jarak_lokasi',
                'biaya_antar_jemput',
                'biaya_cek_awal',
                'waktu_pickup',
                'estimasi_selesai',
                'deadline_perbaikan',
                'keterangan_batal'
            ]);
        });
    }
};
