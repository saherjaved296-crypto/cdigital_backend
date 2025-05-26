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
        Schema::create('customer_and_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('chart_of_account_id')->nullable()->unique()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->text('phone_number')->nullable();
            $table->string('ntn_number')->nullable();
            $table->string('pst_number')->nullable();
            $table->longText('management_notes')->nullable();
            $table->longText('address')->nullable();
            $table->foreignId('client_type_id')->nullable()->constrained('types','id');
            $table->foreignId('govt_department_id')->nullable()->constrained('types','id');
            $table->string('private_institute_name')->nullable();
            $table->enum('type',['VENDOR','CUSTOMER']);
            $table->foreignId('country_id')->nullable()->constrained('demographies','id');
            $table->foreignId('city_id')->nullable()->constrained('demographies','id');
            $table->foreignId('created_by_id')->nullable()->constrained('users','id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users','id');
            $table->unique(['company_id', 'type', 'email'], 'customer_vendor_composite_unique');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_and_vendors');
    }
};
