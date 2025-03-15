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
            $table->enum('client_type',['GOVERNMENT','PRIVATE'])->nullable()->after('description');
            $table->foreignId('department_id')->nullable()->constrained('types','id')->after('client_type');
            $table->string('institute_name')->nullable()->after('department_id');
            $table->date('completion_date')->nullable()->after('institute_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'po_no',
                'po_date',
                'client_type',
                'department_id',
                'institute_name',
            'completion_date',
            ]);
        });
    }
};
