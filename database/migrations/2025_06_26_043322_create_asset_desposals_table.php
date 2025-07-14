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
        Schema::create('asset_desposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->onDelete('cascade');
            $table->foreignId('asset_id')->constrained('assets','id')->onDelete('cascade');
            $table->foreignId('bank_account_id')->constrained('chart_of_accounts','id')->onDelete('cascade');
            $table->string('code');
            $table->date('date');
            $table->string('description');
            $table->decimal('cheque_amount', 15, 2);
            $table->decimal('cost_of_sale', 15, 2);
            $table->string('cheque_number')->nullable();
            $table->integer('number')->default(0);
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
            $table->date('approved_date')->nullable();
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
        Schema::dropIfExists('asset_desposals');
    }
};
