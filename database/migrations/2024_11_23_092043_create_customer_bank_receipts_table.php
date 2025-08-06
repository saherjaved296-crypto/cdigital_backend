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
        Schema::create('customer_bank_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customer_and_vendors','id');
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id');
            $table->string('code')->comment('CBRV-YY-XXXX')->unique();
            $table->date('date');
            $table->string('cheque_number');
            $table->decimal('total_amount',20,2);
            $table->decimal('cheque_amount',20,2);
            $table->date('presenting_date')->nullable();
            $table->decimal('adjusted_amount',20,2)->default(0);
            $table->text('description');
            $table->boolean('on_account')->default(false);
            $table->integer('number')->default(0);
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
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
        Schema::dropIfExists('customer_bank_receipts');
    }
};
