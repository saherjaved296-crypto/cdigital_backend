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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customer_and_vendors','id');
            $table->foreignId('project_id')->nullable()->constrained('projects','id')->setNullOnDelete();
            $table->foreignId('sale_account_id')->nullable()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->string('code')->unique()->message('SI-YY-XXXX');
            $table->date('date');
            $table->string('invoice_number')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('amount',20,2);
            $table->decimal('total_tax_amount',20,2);
            $table->decimal('total_amount',20,2);
            $table->decimal('paid_amount',20,2)->default(0);
            $table->boolean('is_advance_adjust')->default(false);
            $table->boolean('is_credit_note_adjust')->default(false);
            $table->date('approved_date')->nullable();
            $table->integer('number')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
            $table->enum('status',['PENDING','POSTED','CANCELLED'])->default('PENDING');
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
        Schema::dropIfExists('sales');
    }
};
