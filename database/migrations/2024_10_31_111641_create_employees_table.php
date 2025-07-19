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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->onDelete('cascade');    
            $table->foreignId('user_id')->nullable()->constrained('users','id')->onDelete('set null');
            $table->foreignId('refered_by_id')->nullable()->constrained('employees','id')->onDelete('set null');
            $table->foreignId('marital_status_id')->nullable()->constrained('types','id')->onDelete('set null');
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('employment_number')->nullable();
            $table->string('cnic')->unique();
            $table->string('email');
            $table->string('phone_number')->nullable();
            $table->string('mobile_number')->nullable();
            $table->enum('gender',['MALE','FEMALE','OTHER'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('city_of_birth')->nullable();
            $table->string('religion')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->string('nationality')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('ntn_number')->nullable();
            $table->tinyInteger('dependents')->nullable();
            $table->string('next_of_kin')->nullable();
            $table->string('hobbies')->nullable();
            $table->enum('status',['ACTIVE','INACTIVE','LEAVE_WITHOUT_PAY','LEFT','BLACKLIST'])->default('ACTIVE');
            $table->foreignId('with_living_id')->nullable()->constrained('types','id')->onDelete('set null');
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
        Schema::dropIfExists('employees');
    }
};
