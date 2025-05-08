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
        Schema::create('bank_paymet_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_payment_id')->nullable()->constrained('bank_payments','id');
            $table->foreignId('account_id')->constrained('chart_of_accounts','id')->onDeleteCascade();
            $table->decimal('amount',20,2);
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
        Schema::dropIfExists('bank_paymet_items');
    }
};
