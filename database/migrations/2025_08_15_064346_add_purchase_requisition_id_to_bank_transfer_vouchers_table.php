<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_transfer_vouchers', function (Blueprint $table) {
            $table->foreignId('purchase_requisition_id')
                  ->nullable()->after('company_id') 
                  ->constrained('purchase_requisitions', 'id')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bank_transfer_vouchers', function (Blueprint $table) {
            $table->dropForeign(['purchase_requisition_id']);
            $table->dropColumn('purchase_requisition_id');
        });
    }
};

