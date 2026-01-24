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
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->decimal('tax_amount')->default(0)->after('installment_amount');
            $table->decimal('net_payable')->default(0)->after('tax_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operating_agreement_installments', function (Blueprint $table) {
            $table->dropColumn('tax_amount');
            $table->dropColumn('net_payable');
        });
    }
};
