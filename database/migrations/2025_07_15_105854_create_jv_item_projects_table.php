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
        Schema::create('jv_item_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jv_item_id')->constrained('journal_voucher_items','id')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects','id')->cascadeOnDelete();
            $table->decimal('amount',20,2);
            $table->enum('type', ['DEBIT', 'CREDIT']);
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
        Schema::dropIfExists('jv_item_projects');
    }
};
