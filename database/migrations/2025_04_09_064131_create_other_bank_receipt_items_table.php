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
        Schema::create('other_bank_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('other_bank_receipt_id')->constrained('other_bank_receipts','id')->cascadeOnDelete();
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
        Schema::dropIfExists('other_bank_receipt_items');
    }
};
