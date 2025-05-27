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
        Schema::create('purchase_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('vendor_account_id')->constrained('chart_of_accounts','id')->setNullOnDelete();
            $table->foreignId('purchase_requisition_id')->unique()->nullable()->constrained('purchase_requisitions','id')->cascadeOnDelete();
            $table->string('code')->unique()->comment('PV-YY-XXXX');
            $table->date('date');
            $table->date('bill_invoice_date')->nullable();
            $table->string('bill_invoice_number')->nullable();
            $table->longText('description');
            $table->decimal('total_amount',20,2);
            $table->boolean('is_advance_adjust')->default(false);
            $table->boolean('is_debit_note_adjust')->default(false);
            $table->decimal('paid_amount',20,2)->default(0);
            $table->decimal('tax_amount',20,2)->default(0);
            $table->date('posted_date')->nullable();
            $table->integer('number')->default(1);
            $table->foreignId('posted_by_id')->nullable()->constrained('users','id')->setNullOnDelete();
            $table->enum('status',['PENDING','POSTED','CANCELLED'])->default('PENDING');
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
        Schema::dropIfExists('purchase_vouchers');
    }
};
