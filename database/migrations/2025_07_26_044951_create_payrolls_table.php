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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies', 'id');
            $table->foreignId('department_id')->nullable()->constrained('types','id')->onDelete('set null');
            $table->string('code')->comment('PAYROLL-YY-XXXX');
            $table->string('period');
            $table->date('date')->nullable();
            $table->integer('number')->default(1);
            $table->unique(['company_id','code'],'unique_company_payroll_code');
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
            $table->date('approved_date')->nullable();
            $table->foreignId('posted_by_id')->nullable()->constrained('users','id')->setNullOnDelete();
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
        Schema::dropIfExists('payrolls');
    }
};
