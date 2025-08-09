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
        Schema::create('projectables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects','id');
            $table->morphs('projectable');
            $table->decimal('amount',20,2);
            $table->enum('type', ['DEBIT', 'CREDIT']);
            $table->date('date')->nullable();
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
        Schema::dropIfExists('projectables');
    }
};
