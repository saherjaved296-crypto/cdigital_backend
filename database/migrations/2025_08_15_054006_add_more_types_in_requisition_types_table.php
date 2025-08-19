<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requisition_types', function (Blueprint $table) {
            // Step 1: Add new column with updated enum values
            $table->enum('type_new', ['VBP', 'OBP', 'BTV', 'JV'])->after('description');
        });

        // Step 2: Copy existing values into the new column
        DB::table('requisition_types')->update([
            'type_new' => DB::raw('type')
        ]);

        Schema::table('requisition_types', function (Blueprint $table) {
            // Step 3: Drop the old column
            $table->dropColumn('type');
        });

        Schema::table('requisition_types', function (Blueprint $table) {
            // Step 4: Rename new column to original name
            $table->renameColumn('type_new', 'type');
        });
    }

    public function down(): void
    {
        Schema::table('requisition_types', function (Blueprint $table) {
            $table->enum('type_old', ['VBP', 'OBP'])->after('description');
        });

        DB::table('requisition_types')->update([
            'type_old' => DB::raw('type')
        ]);

        Schema::table('requisition_types', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('requisition_types', function (Blueprint $table) {
            $table->renameColumn('type_old', 'type');
        });
    }
};

