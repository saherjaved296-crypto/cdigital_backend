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
        Schema::table('asset_depreciation_items', function (Blueprint $table) {
            $table->foreignId('journal_voucher_id')->nullable()->constrained('journal_vouchers', 'id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_depreciation_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('journal_voucher_id');
        });
    }
};
