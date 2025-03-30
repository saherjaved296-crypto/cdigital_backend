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
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->constrained('projects', 'id')->setNullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->constrained('projects', 'id')->setNullOnDelete();
        });
    }
};
