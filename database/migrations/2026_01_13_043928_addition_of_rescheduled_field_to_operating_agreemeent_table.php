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
        Schema::table('operating_agreements', function (Blueprint $table) {
            $table->unsignedInteger('schedule_version')->default(1);
        });
    }

    /**
     * Reverse the migrations.s
     */
    public function down(): void
    {
        Schema::table('operating_agreements', function (Blueprint $table) {
            $table->dropColumn('schedule_version');
        });
    }
};
