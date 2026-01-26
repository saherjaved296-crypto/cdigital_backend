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
        Schema::create('operating_agreement_installments', function (Blueprint $table) {
            $table->id();
            $table->integer('installment_no')->default(0);
            $table->date('due_date');
            $table->date('period')->comment('To store Y-m-01');
            $table->decimal('total_agreement_amount', 20, 2);
            $table->decimal('installment_amount', 20, 2);
            $table->enum('status', ['PENDING', 'POSTED', 'REJECTED'])->default('PENDING');
            $table->enum('payment_type', ['MONTHLY', 'QUATERLY', 'SIX_MONTHLY', 'YEARLY'])->default('MONTHLY');
            $table->foreignId('operating_agreement_id')->constrained('operating_agreements')->cascadeOnDelete();
            $table->foreignId('created_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('updated_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('journal_voucher_id')->nullable()->constrained()->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreement_installments');
    }
};
