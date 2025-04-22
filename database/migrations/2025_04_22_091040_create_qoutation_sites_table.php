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
        Schema::create('qoutation_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('purchase_quotations','id')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites','id')->cascadeOnDelete();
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
        Schema::dropIfExists('qutation_sites');
    }
};
