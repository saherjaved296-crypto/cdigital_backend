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
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id');
            $table->foreignId('requisition_type_id')->constrained('requisition_types','id')->cascadeOnDelete();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders','id')->cascadeOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained('customer_and_vendors','id')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects','id')->cascadeOnDelete();
            $table->foreignId('project_site_id')->nullable()->constrained('sites','id')->cascadeOnDelete();
            $table->string('pr_no')->nullable();
            $table->text('description');
            $table->date('requisition_date')->nullable();
            $table->decimal('total_amount',20,2);
            $table->date('approved_date')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
            $table->enum('status',['PENDING','APPROVED','REJECTED','CANCELLED'])->default('PENDING');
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
        Schema::dropIfExists('purchase_requisitions');
    }
};
