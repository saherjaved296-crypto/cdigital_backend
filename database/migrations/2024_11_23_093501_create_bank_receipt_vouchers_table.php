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
        Schema::create('bank_receipt_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no');
            $table->string('title');
            $table->double('amount');
            $table->double('outstanding_amount');
            $table->double('current_voucher_recipts');
            
            $table->foreignId('bank_receipt_id')->nullable()->constrained('bank_receipts','id');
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
        Schema::dropIfExists('bank_receipt_vouchers');
    }
};
