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
        // Schema::create('customer_credit_note_items', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('customer_credit_note_id')->constrained('customer_credit_notes','id')->cascadeOnDelete();
        //     $table->foreignId('sale_item_id')->constrained('sale_items','id')->cascadeOnDelete();
        //     $table->decimal('amount',20,2);
        //     $table->text('description')->nullable();
        //     $table->foreignId('created_by_id')->nullable()->constrained('users','id');
        //     $table->foreignId('updated_by_id')->nullable()->constrained('users','id');
        //     $table->softDeletes();
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_credit_note_items');
    }
};
