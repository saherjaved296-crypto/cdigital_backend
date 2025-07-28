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
        Schema::create('customer_vendor_tax_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_vendor_id')->constrained('customer_and_vendors','id')->cascadeOnDelete();
            $table->foreignId('tax_type_id')->constrained('types','id')->cascadeOnDelete();
            $table->string('tax_number');
            $table->text('description')->nullable();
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
        Schema::dropIfExists('customer_vendor_tax_types');
    }
};
