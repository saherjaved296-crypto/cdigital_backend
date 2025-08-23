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
        Schema::table('purchase_quotation_items', function (Blueprint $table) {
            $table->dropForeign(['project_boq_item_id']);
        });

        Schema::table('purchase_quotation_items', function (Blueprint $table) {
            $table->foreignId('project_boq_item_id')
                  ->nullable()
                  ->change()
                  ->constrained('project_boqs', 'id');
        });

        Schema::table('purchase_quotation_items', function (Blueprint $table) {
                $table->foreignId('item_id')
                      ->nullable()
                      ->after('project_boq_item_id')
                      ->constrained('items', 'id')
                      ->onDelete('cascade');
                $table->text('description')->nullable()->after('quotation_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_quotation_items', function (Blueprint $table) {
                $table->dropForeign(['item_id']);
                $table->dropColumn(['item_id','description']);
        });

        Schema::table('purchase_quotation_items', function (Blueprint $table) {
            $table->dropForeign(['project_boq_item_id']);
        });

        Schema::table('purchase_quotation_items', function (Blueprint $table) {
            $table->foreignId('project_boq_item_id')
                  ->nullable(false)
                  ->change()
                  ->constrained('project_boqs', 'id');
        });
    }
};
