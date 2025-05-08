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
        Schema::create('purchase_requisition_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_requisition_id')->constrained('purchase_requisitions','id');
            $table->foreignId('purchase_order_item_id')->constrained('purchase_order_items','id')->cascadeOnDelete();
            $table->foreignId('tax_id')->constrained('taxes', 'id')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->double('amount');
            $table->double('tax_amount')->default(0);
            $table->decimal('amount',20,2);
            $table->decimal('tax_amount',20,2)->default(0);
            $table->integer('quantity')->default(1);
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
        Schema::dropIfExists('purchase_requisition_items');
    }
};
