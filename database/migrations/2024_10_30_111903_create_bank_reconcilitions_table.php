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
        Schema::create('bank_reconcilitions', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');
            $table->string('balance_books');
            $table->string('cheque_no');
            $table->enum('list_cheque',['PRESENT','NOT PRESENT'])->default('PRESENT');
            $table->enum('type',['BANK_RECONCILITION','BANK_RECONCILITION_RECEIPT'])->default('BANK_RECONCILITION');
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
        Schema::dropIfExists('bank_reconcilitions');
    }
};
