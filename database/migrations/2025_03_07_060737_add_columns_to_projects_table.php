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
            $table->string('po_no')->nullable()->after('code');
            $table->date('po_date')->nullable()->after('status');
            $table->string('client_type')->nullable()->after('description');
            $table->string('department')->nullable()->after('client_type');
            $table->date('completion_date')->nullable()->after('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'po_no',
                'po_date',
                'client_type',
                'department',
                'completion_date',
            ]);
        });
    }
};
