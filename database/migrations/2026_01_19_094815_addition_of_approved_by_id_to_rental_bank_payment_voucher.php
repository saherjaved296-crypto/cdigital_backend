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
        Schema::table('rental_bank_payment_vouchers', function (Blueprint $table) {
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_bank_payment_vouchers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by_id');
        });
    }
};
