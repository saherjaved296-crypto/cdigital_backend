<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('purchase_vouchers', function (Blueprint $table) {
            $table->foreignId('approved_by_id')
                  ->nullable()
                  ->constrained('users', 'id')
                  ->onDelete('set null'); // Optional: you can customize this behavior
        });
    }

    public function down()
    {
        Schema::table('purchase_vouchers', function (Blueprint $table) {
            $table->dropForeign(['approved_by_id']);
            $table->dropColumn('approved_by_id');
        });
    }
};
