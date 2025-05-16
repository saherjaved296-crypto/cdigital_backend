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
        Schema::create('vbpv_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_bank_payment_id')->constrained('vendor_bank_payments','id')->cascadeOnDelete();
            $table->foreignId('tax_id')->constrained('taxes','id')->cascadeOnDelete();
            $table->decimal('amount', 20, 2);
            $table->decimal('paid_amount', 20, 2)->default(0);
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
        Schema::dropIfExists('vbpv_taxes');
    }
};
