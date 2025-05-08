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
        Schema::create('customer_refund_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('customer_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('customer_bank_receipt_id')->constrained('customer_bank_receipts','id')->cascadeOnDelete();
            $table->string('code')->comment('CRV-YY-XXXX')->unique();
            $table->date('date');
            $table->string('cheque_number')->nullable();
            $table->text('description');
            $table->decimal('total_amount',20,2);
            $table->decimal('adjusted_amount',20,2);
            $table->decimal('cheque_amount',20,2);
            $table->integer('number')->default(1);
            $table->enum('status',['PENDING','APPROVED','REJECTED'])->default('PENDING');
            $table->date('approved_date')->nullable();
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
        Schema::dropIfExists('customer_refund_vouchers');
    }
};
