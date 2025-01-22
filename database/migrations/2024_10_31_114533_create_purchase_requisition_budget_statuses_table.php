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
        Schema::create('purchase_requisition_budget_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pr_id')->comment('Purchase Requsition_id')->nullable()->constrained('purchase_requisitions','id');
            $table->foreignId('product_id')->nullable()->constrained('products','id');
            $table->string('code');
            $table->longText('description');
            $table->double('amount');
            $table->date('from_date');
            $table->date('to_date');
            $table->date('month');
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
        Schema::dropIfExists('purchase_requisition_budget_statuses');
    }
};
