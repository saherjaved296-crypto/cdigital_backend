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
        Schema::create('vbpv_tpv_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tax_payment_id')->constrained('tax_payments','id')->cascadeOnDelete();
            $table->foreignId('vendor_bank_payment_id')->constrained('vendor_bank_payments','id')->cascadeOnDelete();
            $table->foreignId('vbpv_tax_id')->constrained('vbpv_taxes','id')->cascadeOnDelete();
            $table->foreignId('tax_id')->constrained('taxes','id')->cascadeOnDelete();
            $table->decimal('amount',20,2);
            $table->unique(['vendor_bank_payment_id','vbpv_tax_id','tax_id'],'vbpv_tpv_taxes_unique');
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
        Schema::dropIfExists('vbpv_tpv_taxes');
    }
};
