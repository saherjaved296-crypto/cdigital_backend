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
        Schema::create('vendor_bank_payment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_bank_payment_id')->constrained('vendor_bank_payments','id')->cascadeOnDelete();
            $table->foreignId('purchase_voucher_id')->constrained('purchase_vouchers','id')->cascadeOnDelete();
            $table->decimal('amount', 20, 2);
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
        Schema::dropIfExists('vendor_bank_payment_items');
    }
};
