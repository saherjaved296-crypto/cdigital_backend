<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_cheques', function (Blueprint $table) {
            $table->dropColumn('presenting_date');
        });
    }

    public function down(): void
    {
        Schema::table('bank_cheques', function (Blueprint $table) {
            $table->date('presenting_date')->nullable();
        });
    }
};

