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
            $table->string('code');
            $table->date('pv_date');
            $table->foreignId('vendor_id')->nullable()->constrained('customer_and_vendors','id');
            $table->date('bill_date');
            $table->string('bill_no');
            $table->double('total_amount');
            $table->double('amount_paid');
            $table->double('tax_paid');
            $table->date('paid_date');
            $table->longText('description');
            $table->string('pv_posting');
            $table->date('posted_date');
            $table->string('bpv_adjusted');
            $table->string('lease')->nullable();
            $table->string('org_station');
            $table->date('end_date');
            $table->string('pv_chief');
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
