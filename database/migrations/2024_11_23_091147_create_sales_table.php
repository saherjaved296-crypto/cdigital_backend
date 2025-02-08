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
            $table->string('sn')->unique();
            $table->date('sale_date');
            $table->string('other_inv_no');
            $table->enum('type',['SALE','FC_SALE','OTHER'])->default('sale');
            $table->longText('description')->nullable();
            $table->double('total_amount');
            $table->longText('balance');
            $table->foreignId('customer_id')->nullable()->constrained('customer_and_vendors','id');
            $table->foreignId('chart_of_account_id')->nullable()->constrained('chart_of_accounts','id');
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
