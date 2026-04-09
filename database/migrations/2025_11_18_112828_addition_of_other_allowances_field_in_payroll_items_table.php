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
        Schema::table('payroll_items', function (Blueprint $table) {
            $table->decimal('allowances_other', 20, 2)->default(0)->after('allowances');
            $table->decimal('gross_salary', 20, 2)->default(0)->after('allowances_other');
            $table->decimal('net_salary', 20, 2)->default(0)->after('contributions');
            $table->decimal('net_pay', 20, 2)->default(0)->after('contributions');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_items', function (Blueprint $table) {
            $table->dropColumn(['allowances_other', 'gross_salary', 'net_salary', 'net_pay']);
        });
    }
};
