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
        Schema::create('bank_transfer_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->comment('e.g. BTV-25-0001');
            $table->date('date');
            $table->longText('description')->nullable();
            $table->string('cheque_no');
            $table->enum('status',['PENDING','APPROVED','REJECTED'])->default('PENDING');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->decimal('total_amount', 20, 2)->default(0);
            $table->date('approved_date')->nullable();
            $table->foreignId('company_id')->nullable()->constrained('companies','id');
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
        Schema::dropIfExists('bank_transfer_vouchers');
    }
};
