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
            $table->foreignId('vendor_id')->constrained('customer_and_vendors','id')->setNullOnDelete();
            $table->foreignId('purchase_order_id')->unique()->nullable()->constrained('purchase_orders','id')->cascadeOnDelete();
            $table->string('code')->unique()->comment('PV-YY-XXXX');
            $table->date('date');
            $table->date('bill_invoice_date')->nullable();
            $table->string('bill_invoice_number')->nullable();
            $table->longText('description');
            $table->double('total_amount');
            $table->boolean('is_advance_adjust')->default(false);
            $table->boolean('is_debit_note_adjust')->default(false);
            $table->double('paid_amount')->default(0);
            $table->double('tax_amount')->default(0);
            // $table->date('paid_date')->nullable();
            // $table->string('lease')->nullable();
            // $table->string('org_station');
            // $table->date('end_date');
            // $table->string('pv_chief');
            $table->date('posted_date')->nullable();
            $table->foreignId('posted_by_id')->nullable()->constrained('users','id')->setNullOnDelete();
            $table->enum('status',['PENDING','APPROVED','CANCELLED'])->default('PENDING');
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
