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
        Schema::table('bank_cheques', function (Blueprint $table) {
            $table->date('chequable_date')->after('chequable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_cheques', function (Blueprint $table) {
            $table->dropColumn('chequable_date');
        });
    }
};
