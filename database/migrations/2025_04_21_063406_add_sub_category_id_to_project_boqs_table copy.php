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
        Schema::table('project_boqs', function (Blueprint $table) {
            $table->foreignId('sub_category_id')
            ->nullable()
            ->constrained('categories')
            ->cascadeOnDelete();      
        });
    }

    public function down()
    {
        Schema::table('project_boqs', function (Blueprint $table) {
            $table->dropForeign(['sub_category_id']);
            $table->dropColumn('sub_category_id');
        });
    }
};
