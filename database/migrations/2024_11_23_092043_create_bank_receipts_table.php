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
        Schema::create('bank_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('brv_no')->comment('Bank Receipts voucher No');
            $table->date('br_date');
            $table->enum('type',['BANK_RECEIPT','OTHER_BANK_RECEIPT']);
            $table->string('checque_no');
            $table->double('amount');
            $table->double('credit_cost');
            $table->double('received_amount');
            $table->double('gain/loss');
            $table->double('balance');
            $table->double('discount');
            $table->double('tax');
            $table->double('gst');
            $table->double('TQT');
            $table->string('status');
            $table->foreignId('customer_id')->nullable()->constrained('customer_and_vendors','id');
            $table->foreignId('receipt_bank')->nullable()->comment('account no for given')->constrained('chart_of_accounts','id');
            $table->foreignId('deposit_bank')->nullable()->comment('account no for given')->constrained('chart_of_accounts','id');
            $table->foreignId('created_by_id')->nullable()->constrained('users','id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users','id');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
