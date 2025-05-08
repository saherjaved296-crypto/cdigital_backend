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
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->comment('company')->constrained('companies','id');
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts','id');
            $table->foreignId('account_category_id')->nullable()->comment('type')->constrained('account_categories','id');
            $table->enum('type',['GROUP','DETAIL']);
            $table->enum('account_nature',['ASSETS','LIABILITIES','EQUITY','INCOME','EXPENSE','NONE']);
            $table->enum('account_type',['RECEIVABLE_ACCOUNT','PAYABLE_ACCOUNT','BANK_ACCOUNT','NORMAL_ACCOUNT'])->nullable();
            $table->string('name');
            $table->string('account_number')->unique();
            $table->integer('number');
            $table->tinyInteger('level')->default(1);
            $table->boolean('open_item')->default(1);
            $table->boolean('active')->default(1);
            $table->boolean('allow_negative_balance')->default(0);
            $table->boolean('extention')->default(1);
            $table->integer('credit_days')->default(0);
            $table->decimal('credit_limit', 20, 2)->default(0);
            $table->decimal('rate', 20, 2)->default(0);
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
        Schema::dropIfExists('chart_of_accounts');
    }
};
