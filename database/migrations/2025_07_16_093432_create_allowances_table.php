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
        Schema::create('allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies', 'id');
            $table->foreignId('frequancy_id')->constrained('types', 'id');
            $table->string('name');
            $table->string('code');
            $table->enum('type', ['ALLOWANCE', 'DEDUCTION','CONTRIBUTION']);
            $table->enum('amount_type', ['PERCENTAGE', 'FIXED']);
            $table->decimal('percentage', 5, 2)->nullable();
            $table->decimal('fixed', 10, 2)->nullable();
            $table->decimal('total_amount', 10, 2)->default(0.0);
            $table->decimal('max_amount', 10, 2)->default(0.0);
            $table->decimal('min_amount', 10, 2)->default(0.0);
            $table->decimal('salary_limit', 10, 2)->default(0.0);
            $table->decimal('age_limit', 10, 2)->default(0.0);
            $table->enum('amount_based_on', ['BASIC_SALARY', 'GROSS_SALARY']);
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
        Schema::dropIfExists('allowances');
    }
};
