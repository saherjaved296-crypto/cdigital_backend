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
        Schema::create('bank_reconcilition_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_reconcilition_id')->nullable()->constrained('bank_reconcilitions','id');
            $table->string('voucher_no');
            $table->string('cheque_no');
            $table->date('cheque_date');
            $table->string('description');
            $table->decimal('cheque_amount',20,2)->default(0);
            $table->enum('present',['YES','NO'])->default('YES');
           
            $table->foreignId('customer_id')->nullable()->constrained('customer_and_vendors','id');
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
        Schema::dropIfExists('bank_reconcilition_payments');
    }
};
