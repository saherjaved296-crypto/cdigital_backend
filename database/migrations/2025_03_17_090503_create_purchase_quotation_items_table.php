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
        Schema::create('purchase_quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_quotation_id')->constrained('purchase_quotations','id');
            $table->foreignId('purchase_requisition_item_id')->constrained('purchase_requisition_items','id');
            $table->foreignId('item_id')->constrained('items','id')->cascadeOnDelete();
            $table->integer('estimated_price')->default(0);
            $table->integer('quotation_price')->default(0);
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
        Schema::dropIfExists('purchase_quotation_items');
    }
};
