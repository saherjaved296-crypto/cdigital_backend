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
            $table->foreignId('purchase_requisition_id')->nullable()->constrained('purchase_requisitions','id');
            $table->foreignId('project_boq_id')->nullable()->constrained('project_boqs','id')->cascadeOnDelete();
            $table->foreignId('other_boq_id')->nullable()->constrained('other_boq_items','id')->cascadeOnDelete();
            $table->longText('item_detail')->nullable();
            $table->double('estimated_price');
            $table->integer('quantity');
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
