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
        Schema::table('asset_desposals', function (Blueprint $table) {
            $table->decimal('proceed_amount', 15, 2)->after('description');

            $table->decimal('cheque_amount', 15, 2)->after('bank_account_id')->change();
            $table->string('cheque_number')->after('cheque_amount')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_desposals', function (Blueprint $table) {
            $table->dropColumn('proceed_amount');
        });
    }
};
