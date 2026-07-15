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
            $table->boolean('is_indent')->default(false)->after('is_one_stop');
            $table->string('nama_sparepart_indent')->nullable()->after('is_indent');
            $table->integer('estimasi_hari_indent')->nullable()->after('nama_sparepart_indent');
            $table->decimal('harga_sparepart_indent', 12, 2)->nullable()->after('estimasi_hari_indent');
            $table->string('status_indent')->default('none')->after('harga_sparepart_indent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['is_indent', 'nama_sparepart_indent', 'estimasi_hari_indent', 'harga_sparepart_indent', 'status_indent']);
        });
    }
};
