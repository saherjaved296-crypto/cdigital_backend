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
        Schema::create('purchase_quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects','id')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('customer_and_vendors','id')->cascadeOnDelete();
            $table->string('pq_no')->nullable();
            $table->date('quotation_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->text('payment_terms')->nullable();
            $table->date('approved_date')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
            $table->enum('status',['PENDING','APPROVED','REJECTED','CANCELLED'])->default('PENDING');
            $table->enum('qoutation_status',['PENDING','COMPLETED'])->default('PENDING');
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
        Schema::dropIfExists('purchase_quotations');
    }
};
