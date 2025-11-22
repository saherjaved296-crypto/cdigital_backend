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
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies', 'id');
            $table->string('key')->unique('unique_setting_key');
            $table->string('label');
            $table->enum('type', ['DEBIT', 'CREDIT']);
            $table->foreignId('chart_of_account_id')->nullable()->constrained('chart_of_accounts', 'id');
            $table->foreignId('created_by_id')->nullable()->constrained('users', 'id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users', 'id');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_settings');
    }
};
