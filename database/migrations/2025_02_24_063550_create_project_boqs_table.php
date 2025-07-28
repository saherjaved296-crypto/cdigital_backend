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
        Schema::create('project_boqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->comment('For Project id')->constrained('projects','id')->cascadeOnDelete();
            $table->foreignId('sub_category_id')->nullable()->constrained('categories','id')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items','id')->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('po_unit_price',20,2);
            $table->decimal('budget_unit_price',20,2);
            $table->longText('description')->nullable();
            $table->foreignId('created_by_id')->nullable()->constrained('users','id');
            $table->foreignId('updated_by_id')->nullable()->constrained('users','id');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_boqs');
    }
};
