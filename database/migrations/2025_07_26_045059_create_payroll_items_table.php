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
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->nullable()->constrained('payrolls','id')->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained('employees','id')->onDelete('cascade');
            $table->decimal('basic_pay', 20, 2);
            $table->decimal('overtime', 20, 2)->default(0);
            $table->tinyInteger('leave_without_pay_days')->default(0);
            $table->decimal('leave_without_pay_amount', 20, 2)->default(0);
            $table->decimal('allowances', 20, 2)->default(0);
            $table->decimal('deductions', 20, 2)->default(0);
            $table->decimal('contributions', 20, 2)->default(0);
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
        Schema::dropIfExists('payroll_items');
    }
};
