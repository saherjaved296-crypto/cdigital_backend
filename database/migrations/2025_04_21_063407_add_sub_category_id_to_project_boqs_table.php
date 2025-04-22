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
        Schema::table('purchase_requisition_items', function (Blueprint $table) {
            $table->foreignId('project_boq_id')->nullable()->constrained('project_boqs','id')->cascadeOnDelete();      
        });
    }

    public function down()
    {
        Schema::table('purchase_requisition_items', function (Blueprint $table) {
            $table->dropForeign(['project_boq_id']);
            $table->dropColumn('project_boq_id');
        });
    }
};
