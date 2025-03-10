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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('budget')->nullable()->after('code');
            $table->date('date_of_creation')->nullable()->after('status');
            $table->date('date_of_approval')->nullable()->after('date_of_creation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'budget',
                'date_of_creation',
                'date_of_approval',
            ]);
        });
    }
};
