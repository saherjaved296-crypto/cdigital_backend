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
        Schema::create('employee_education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees','id')->onDelete('cascade');
            $table->foreignId('education_level_id')->nullable()->constrained('types','id')->onDelete('set null');
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->string('institute_name')->nullable();
            $table->string('institute_address')->nullable();
            $table->string('institute_city')->nullable();
            $table->text('description')->nullable();
            $table->text('cgpa')->nullable();
            $table->text('percentage')->nullable();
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
        Schema::dropIfExists('employee_education');
    }
};
