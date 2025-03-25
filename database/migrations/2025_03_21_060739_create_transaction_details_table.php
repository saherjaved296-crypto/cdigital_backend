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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions','id')->cascadeOnDelete();
            $table->foreignId('chart_of_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->decimal('amount', 20, 2)->default(0);
            $table->enum('type',['DEBIT','CREDIT']);
            $table->text('description')->nullable();
            $table->text('referance')->nullable();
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
        Schema::dropIfExists('transaction_details');
    }
};
