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
        Schema::create('petty_cash_items', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->foreignId('chart_of_account_id')->comment('For Code and Description and account name')->nullable()->constrained('petty_cashes','id');
            $table->foreignId('project_id')->comment('For Projects')->nullable()->constrained('projects','id');
            $table->foreignId('site_id')->comment('For Sites')->nullable()->constrained('sites','id');
            $table->double('amount');
            $table->longText('payee/description');
            $table->foreignId('petty_cash_id')->nullable()->constrained('petty_cashes','id');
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
        Schema::dropIfExists('petty_cash_items');
    }
};
