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
        Schema::create('customer_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customer_and_vendors','id');
            $table->foreignId('sale_account_id')->constrained('chart_of_accounts','id');
            $table->foreignId('sale_id')->constrained('sales','id');
            $table->date('date')->nullable();
            $table->string('code')->unique()->message('CCN-YY-XXXX');
            $table->decimal('amount',20,2);
            $table->decimal('total_amount',20,2);
            $table->decimal('paid_amount')->default(0);
            $table->text('description')->nullable();
            $table->integer('number')->default(1);
            $table->boolean('is_adjusted')->default(false);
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
        Schema::dropIfExists('customer_credit_notes');
    }
};
