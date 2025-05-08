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
        Schema::create('vendor_debit_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_debit_note_id')->constrained('vendor_debit_notes','id')->cascadeOnDelete();
            $table->foreignId('purchase_voucher_item_id')->constrained('purchase_voucher_items','id');
            $table->foreignId('chart_of_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->decimal('amount',20,2);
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
        Schema::dropIfExists('vendor_debit_note_items');
    }
};
