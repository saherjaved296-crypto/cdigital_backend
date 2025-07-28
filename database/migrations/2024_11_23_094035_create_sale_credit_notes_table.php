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
        Schema::create('sale_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('credit_note_no')->unique();
            $table->date('cn_date');
            $table->longText('description')->nullable();
            $table->decimal('amount',20,2);
            $table->decimal('balance',20,2);
            $table->foreignId('sale_id')->nullable()->constrained('sales','id');
            $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts','id');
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
        Schema::dropIfExists('sale_credit_notes');
    }
};
