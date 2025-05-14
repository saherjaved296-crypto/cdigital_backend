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
        Schema::create('other_bank_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('purchase_requisition_id')->unique()->nullable()->constrained('purchase_requisitions','id')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id')->onDeleteCascade();
            $table->string('code')->comment('BPV-YY-XXXX');
            $table->date('date');
            $table->string('cheque_number');
            $table->decimal('total_amount',20,2);
            $table->decimal('outstanding_amount',20,2)->default(0);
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
