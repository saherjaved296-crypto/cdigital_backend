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
        Schema::create('bank_cheques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id');
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id');
            $table->string('cheque_number');
            $table->decimal('cheque_amount',20,2);
            $table->date('presenting_date')->nullable();
            $table->date('presented_date')->nullable();
            $table->enum('status',['PRESENTED','NON_PRESENTED'])->default('NON_PRESENTED');  
            $table->unsignedBigInteger('chequable_id');
            $table->string('chequable_type');
            $table->enum('type',['DEBIT', 'CREDIT'])->default('CREDIT');
            $table->unique(['company_id', 'bank_account_id', 'cheque_number'], 'unique_bank_cheques');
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
        Schema::dropIfExists('bank_cheques');
    }
};
