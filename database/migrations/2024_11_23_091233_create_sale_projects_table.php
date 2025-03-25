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
        Schema::create('sale_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales','id')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects','id')->setNullOnDelete();
            $table->longtext('description')->nullable();
            $table->double('amount');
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
        Schema::dropIfExists('sale_projects');
    }
};
