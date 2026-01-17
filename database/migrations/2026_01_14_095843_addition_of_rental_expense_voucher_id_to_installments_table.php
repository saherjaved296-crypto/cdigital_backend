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
        // oa_installments_expense_voucher_id --> required for shorter index name
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->foreignId('rental_expense_voucher_id')->nullable()->after('updated_at')->constrained('rental_expense_vouchers', 'id', 'oa_installments_expense_voucher_id')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rental_expense_voucher_id');
        });
    }
};
