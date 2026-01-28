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
        Schema::table('pv_vbpv_taxes', function (Blueprint $table) {
            $table->foreignId('purchase_voucher_tax_id')->after('pv_vbpv_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pv_vbpv_taxes', function (Blueprint $table) {
            $table->dropForeign('purchase_voucher_tax_id');
        });
    }
};
