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
        Schema::create('rental_bank_payment_vouchers', function (Blueprint $table) {
            $table->id();

            $table->string('code')->comment('e.g. RBPV-26-0001');
            $table->integer('number')->default(0)->comment('Used to generate unique code');
            $table->date('date');
            $table->string('cheque_number');
            $table->longText('description')->nullable();
            $table->decimal('total_amount', 20, 2)->default(0);
            $table->decimal('tax_amount', 20, 2)->default(0);
            $table->decimal('investor_expense', 20, 2)->default(0);
            $table->decimal('cheque_amount', 20, 2)->default(0);
            $table->enum('status', ['PENDING', 'POSTED', 'REJECTED'])->default('PENDING');

            $table->foreignId('company_id')->constrained('companies', 'id')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('chart_of_accounts', 'id')->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained('customer_and_vendors', 'id')->nullOnDelete();
            $table->foreignId('created_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('updated_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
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
        Schema::dropIfExists('rental_bank_payment_voucher');
    }
};
