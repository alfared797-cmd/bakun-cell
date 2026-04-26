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
        Schema::table('services', function (Blueprint $row) {
            $row->foreignId('service_fee_id')->nullable()->constrained('service_fees')->nullOnDelete()->after('teknisi_id');
            $row->boolean('is_one_stop')->default(false)->after('service_fee_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $row) {
            $row->dropForeign(['service_fee_id']);
            $row->dropColumn(['service_fee_id', 'is_one_stop']);
        });
    }
};
