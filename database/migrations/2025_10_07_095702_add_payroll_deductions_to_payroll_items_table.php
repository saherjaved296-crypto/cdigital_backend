<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPayrollDeductionsToPayrollItemsTable extends Migration
{
    public function up()
    {
        Schema::table('payroll_items', function (Blueprint $table) {
            $table->decimal('imprest', 20, 2)->default(0)->after('basic_pay');
            $table->decimal('advance', 20, 2)->default(0)->after('imprest');
            $table->decimal('tax', 20, 2)->default(0)->after('advance');
            $table->decimal('other', 20, 2)->default(0)->after('tax');
        });
    }

    public function down()
    {
        Schema::table('payroll_items', function (Blueprint $table) {
            $table->dropColumn(['imprest', 'advance', 'tax', 'other']);
        });
    }
}

