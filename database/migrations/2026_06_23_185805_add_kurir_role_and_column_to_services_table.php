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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->change();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('kurir_id')->nullable()->after('teknisi_id')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['kurir_id']);
            $table->dropColumn('kurir_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'customer', 'teknisi'])->default('customer')->change();
        });
    }
};
