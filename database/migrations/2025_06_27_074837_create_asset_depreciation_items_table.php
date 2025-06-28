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
        Schema::create('asset_depreciation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_depreciation_id')->constrained('asset_depreciations','id')->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained('assets','id')->cascadeOnDelete();
            $table->decimal('written_down_value', 15, 2);
            $table->decimal('accumulated_depreciation', 15, 2);
            $table->decimal('current_depreciation', 15, 2);
            $table->decimal('depreciation_rate', 15, 2);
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
        Schema::dropIfExists('asset_accumulated_depreciation_items');
    }
    
};



