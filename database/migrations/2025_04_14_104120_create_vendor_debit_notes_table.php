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
        Schema::create('vendor_debit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('vendor_account_id')->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->foreignId('purchase_voucher_id')->nullable()->constrained('purchase_vouchers','id')->cascadeOnDelete();
            $table->string('code')->unique();
            $table->date('date');
            $table->decimal('total_amount',20,2);
            $table->text('description');
            $table->integer('number')->default(1);
            $table->boolean('on_account')->default(false);
            $table->boolean('is_adjusted')->default(false);
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
            $table->date('approval_date')->nullable();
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
        Schema::dropIfExists('vendor_debit_notes');
    }
};
