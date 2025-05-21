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
        Schema::create('vendor_bank_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('vendor_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('less_tax_account_id')->nullable()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->string('code')->message('BPV-YY-XXXX');
            $table->date('date');
            $table->string('cheque_number');
            $table->text('description');
            $table->decimal('total_amount', 20, 2);
            $table->decimal('adjusted_amount', 20, 2)->default(0);
            $table->decimal('less_tax_amount', 20, 2)->default(0);
            $table->decimal('cheque_amount', 20, 2);
            $table->boolean('on_account')->default(false);
            $table->integer('number')->default(0);
            $table->enum('status',['PENDING','POSTED','CANCELLED'])->default('PENDING');
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id')->cascadeOnDelete();
            $table->date('approved_date')->nullable();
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
        Schema::dropIfExists('vendor_bank_payments');
    }
};
