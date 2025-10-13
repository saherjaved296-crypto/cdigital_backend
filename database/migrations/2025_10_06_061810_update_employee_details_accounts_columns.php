<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateEmployeeDetailsAccountsColumns extends Migration
{
    public function up()
    {
        Schema::table('employee_details', function (Blueprint $table) {
            // Drop old string columns
            $table->dropColumn(['impresed_account', 'adv_account']);

            // Add new foreign key columns
            $table->foreignId('impresed_account')
                ->nullable()
                ->after('working_hours')
                ->constrained('chart_of_accounts', 'id')
                ->onDelete('set null');

            $table->foreignId('adv_account')
                ->nullable()
                ->after('impresed_account')
                ->constrained('chart_of_accounts', 'id')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('employee_details', function (Blueprint $table) {
            // Drop new foreign keys and columns
            $table->dropForeign(['impresed_account']);
            $table->dropForeign(['adv_account']);
            $table->dropColumn(['impresed_account', 'adv_account']);

            // Restore old string columns
            $table->string('impresed_account')->nullable();
            $table->string('adv_account')->nullable();
        });
    }
}

