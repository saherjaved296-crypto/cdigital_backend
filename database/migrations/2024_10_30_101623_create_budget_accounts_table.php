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
        Schema::create('budget_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->nullable()->comment('for Budget One to Many')->constrained('budgets','id');
            $table->foreignId('chart_of_account_id')->nullable()->comment('account no and name on basis of budget distribution')->constrained('chart_of_accounts','id');
            $table->string('july');
            $table->string('aug');
            $table->string('sep');
            $table->string('oct');
            $table->string('nov');
            $table->string('dec');
            $table->string('jan');
            $table->string('feb');
            $table->string('amount');
            $table->string('evenly_distribution');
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
        Schema::dropIfExists('budget_accounts');
    }
};
