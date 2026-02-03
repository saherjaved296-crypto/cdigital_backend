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
        Schema::table('sale_customer_bank_receipt_taxes', function (Blueprint $table) {
            $table->foreignId('sale_tax_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_customer_bank_receipt_taxes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sale_tax_id');
        });
    }
};
