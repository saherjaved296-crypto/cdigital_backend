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
        Schema::create('total_sale_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_bank_receipt_id')->constrained('customer_bank_receipts','id')->cascadeOnDelete();
            $table->foreignId('tax_id')->constrained('taxes','id')->cascadeOnDelete();
            $table->decimal('amount', 20, 2);
            $table->boolean('is_paid')->default(false);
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
        Schema::dropIfExists('total_sale_taxes');
    }
};
