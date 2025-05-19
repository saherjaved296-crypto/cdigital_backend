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
        Schema::create('purchase_voucher_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_voucher_id')->constrained('purchase_vouchers','id')->onDelete('cascade');
            $table->foreignId('tax_id')->constrained('taxes','id')->onDelete('cascade');
            $table->decimal('amount',10,2);
            $table->decimal('paid_amount',10,2)->default(0)->comment('paid ammount will be effect in the vendor bank payment voucher.');;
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
        Schema::dropIfExists('purchase_voucher_taxes');
    }
};
