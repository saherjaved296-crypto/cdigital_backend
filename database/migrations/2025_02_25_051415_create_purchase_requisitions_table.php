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
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('pr_no')->nullable();
            $table->date('requisition_date')->nullable();
            $table->foreignId('type_id')->nullable()->constrained('types','id');
            $table->foreignId('project_id')->nullable()->constrained('projects','id');
            $table->tinyInteger('site_id')->nullable();
            $table->integer('expense_amount')->nullable();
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
        Schema::dropIfExists('purchase_requisitions');
    }
};
