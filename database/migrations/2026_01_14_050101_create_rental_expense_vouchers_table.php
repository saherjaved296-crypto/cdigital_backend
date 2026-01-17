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
        Schema::create('rental_expense_vouchers', function (Blueprint $table) {
            $table->id();

            $table->date('date');
            $table->date('period');

            $table->string('code')->comment('e.g. REV-26-0001');
            $table->integer('number')->default(0)->comment('Used to generate unique code');
            $table->enum('status', ['PENDING', 'POSTED', 'REJECTED'])->default('PENDING');

            $table->decimal('total_amount', 20, 2)->default(0);

            $table->foreignId('created_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('updated_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_expense_vouchers');
    }
};
