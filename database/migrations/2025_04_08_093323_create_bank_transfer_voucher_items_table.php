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
        Schema::create('bank_transfer_voucher_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_transfer_voucher_id')->constrained('bank_transfer_vouchers','id')->cascadeOnDelete();
            $table->foreignId('chart_of_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            // $table->string('cheque_number');
            $table->decimal('amount', 20, 2)->default(0);
            $table->enum('type',['DEBIT','CREDIT']);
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
        Schema::dropIfExists('bank_transfer_voucher_items');
    }
};
