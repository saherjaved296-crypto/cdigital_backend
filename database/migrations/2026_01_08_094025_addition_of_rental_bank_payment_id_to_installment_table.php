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
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->foreignId('rbpv_id')->comment('rental bank payment voucher id')->nullable()->constrained('rental_bank_payment_vouchers')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rbpv_id');
        });
    }
};
