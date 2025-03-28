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
        Schema::create('bank_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id')->onDeleteCascade();
            $table->string('code')->comment('BPV-YY-XXXX');
            $table->date('date');
            $table->string('cheque_number');
            $table->double('total_amount');
            $table->double('balance');
            $table->double('outstanding_amount');
            $table->longText('description');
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
        Schema::dropIfExists('bank_payments');
    }
};
