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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('purchase_quotation_id')->constrained('purchase_quotations','id')->cascadeOnDelete();
            $table->string('po_number')->nullable();
            $table->date('purchase_order_date')->nullable();
            $table->date('purchase_delivery_date')->nullable();
            $table->enum('status',['PENDING','APPROVED','COMPLETED'])->nullable()->default('PENDING');
            $table->text('description')->nullable();
            $table->date('approved_date')->nullable();
            $table->decimal('total_amount_with_tax',20,2)->nullable();
            $table->decimal('total_amount_without_tax',20,2)->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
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
        Schema::dropIfExists('purchase_orders');
    }
};
