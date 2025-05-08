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
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders','id')->cascadeOnDelete();
            $table->foreignId('purchase_quotation_item_id')->constrained('purchase_quotation_items','id')->cascadeOnDelete();
            $table->foreignId('tax_id')->nullable()->constrained('taxes','id')->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            $table->integer('remaining_quantity')->default(0);
            $table->decimal('negotiated_unit_price',20,2)->default(0);
            $table->decimal('tax_percent',5,2)->default(0);
            $table->decimal('unit_tax_amount',20,2)->default(0);
            $table->decimal('negotiated_unit_price_with_tax',20,2)->default(0);
            $table->decimal('negotiated_total_price_with_tax',20,2)->default(0);
            $table->decimal('negotiated_total_price_with_out_tax',20,2)->default(0);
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
        Schema::dropIfExists('purchase_order_items');
    }
};
