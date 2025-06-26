<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_quotations', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('purchase_vouchers', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('other_bank_payments', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('vendor_bank_payments', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('vendor_debit_notes', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('customer_refund_vouchers', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('tax_payments', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('bank_transfer_vouchers', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('customer_bank_receipts', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('other_bank_receipts', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('customer_credit_notes', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('journal_vouchers', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });

        Schema::table('petty_cashes', function (Blueprint $table) {
            $table->text('reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('purchase_quotations', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('purchase_vouchers', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('other_bank_payments', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('vendor_bank_payments', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('vendor_debit_notes', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('customer_refund_vouchers', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('tax_payments', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('bank_transfer_vouchers', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('customer_bank_receipts', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('other_bank_receipts', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('customer_credit_notes', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('journal_vouchers', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('petty_cashes', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
    }
};
