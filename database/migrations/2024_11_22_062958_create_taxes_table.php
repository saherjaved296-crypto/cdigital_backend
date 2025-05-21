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
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('company_tax_account_id')->nullable()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('vendor_tax_account_id')->nullable()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_withholding')->default(false);
            $table->decimal('percentage',5,2)->nullable();
            $table->decimal('fixed_amount',20,2)->nullable();
            $table->enum('type',['PERCENTAGE','FIXED_AMOUNT']);
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->enum('status',['ACTIVE','BLOCKED'])->default('ACTIVE');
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
        Schema::dropIfExists('taxes');
    }
};
