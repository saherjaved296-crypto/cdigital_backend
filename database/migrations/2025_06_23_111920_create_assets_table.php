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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->onDelete('cascade');
            $table->foreignId('purchase_voucher_id')->nullable()->constrained('purchase_vouchers','id')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('types','id')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('types','id')->onDelete('cascade');
            $table->foreignId('department_id')->constrained('types','id')->onDelete('cascade');
            $table->foreignId('vehicle_make_id')->nullable()->constrained('types','id')->onDelete('cascade');
            $table->foreignId('vehicle_model_id')->nullable()->constrained('types','id')->onDelete('cascade');
            $table->foreignId('vehicle_type_id')->nullable()->constrained('types','id')->onDelete('cascade');
            $table->foreignId('custodian_id')->constrained('employees','id')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('employees','id')->onDelete('cascade');
            $table->foreignId('asset_account_id')->constrained('chart_of_accounts','id')->onDelete('cascade');
            $table->foreignId('depreciation_account_id')->constrained('chart_of_accounts','id')->onDelete('cascade');
            $table->foreignId('expense_account_id')->constrained('chart_of_accounts','id')->onDelete('cascade');
            $table->string('code');
            $table->string('serial_number');
            $table->string('color')->nullable( );
            $table->date('registration_date')->nullable();
            $table->date('acquisition_date')->nullable();
            $table->date('in_service_date')->nullable();
            $table->string('description')->nullable();
            $table->decimal('depreciation_rate', 10, 2);
            $table->decimal('cost', 15, 2);
            $table->decimal('accumulated_depreciation', 15, 2)->default(0.00);
            $table->integer('number')->default(0);
            $table->enum('asset_type',['VEHICLE','OTHER'])->default('OTHER');
            $table->enum('asset_status',['OWNED','LEASED'])->default('OWNED');
            $table->enum('condition',['NEW','USED','DAMAGED'])->default('NEW');
            $table->enum('status',['PENDING','APPROVED','REJECTED'])->default('PENDING');
            $table->string('agreement_number')->nullable();
            $table->date('approved_date')->nullable();
            $table->foreignId('created_by_id')->nullable()->constrained('users','id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users','id');
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
