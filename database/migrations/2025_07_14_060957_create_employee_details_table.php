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
        Schema::create('employee_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees','id')->onDelete('cascade');
            $table->foreignId('job_title_id')->nullable()->constrained('types','id')->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained('types','id')->onDelete('set null');
            $table->decimal('basic_pay', 20, 2)->default(0);
            $table->decimal('gross_pay', 20, 2)->default(0);
            $table->date('joining_date')->nullable();
            $table->string('account_code')->nullable();
            $table->string('bank_account_code')->nullable();
            $table->string('bank_account_title')->nullable();
            $table->time('check_in_time')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('impresed_account')->nullable();
            $table->string('adv_account')->nullable();
            $table->string('eobi_number')->nullable();
            $table->string('ss_number')->nullable();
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
        Schema::dropIfExists('employee_details');
    }
};
