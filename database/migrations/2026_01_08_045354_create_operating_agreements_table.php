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
        Schema::create('operating_agreements', function (Blueprint $table) {
            $table->id();

            $table->string('code')->comment('e.g. AGR-26-0001');
            $table->integer('number')->default(0)->comment('Used to generate unique code');
            $table->date('date');
            $table->string('reference_number');
            $table->longText('description')->nullable();
            $table->decimal('total_amount', 20, 2)->default(0);
            $table->decimal('installment_amount', 20, 2)->default(0);
            $table->decimal('security_amount', 20, 2)->default(0);
            $table->integer('installments');
            $table->date('first_installment_date');

            $table->enum('payment_type', ['MONTHLY', 'QUATERLY', 'SIX_MONTHLY', 'YEARLY'])->default('MONTHLY');
            $table->enum('status', ['PENDING', 'POSTED', 'REJECTED'])->default('PENDING');
            $table->enum('agreement_status', ['NORMAL', 'RESCHEDULED', 'CLOSED'])->default('NORMAL');

            $table->foreignId('company_id')->constrained('companies', 'id');
            $table->foreignId('account_category_id')->constrained('account_categories', 'id');
            $table->foreignId('vendor_account_id')->constrained('chart_of_accounts', 'id');

            $table->foreignId('created_by_id')->nullable()->constrained('users', 'id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users', 'id');
            $table->foreignId('approved_by_id')->nullable()->constrained('users', 'id');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
