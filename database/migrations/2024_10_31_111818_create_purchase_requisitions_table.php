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
            $table->foreignId('type_id')->nullable()->comment('For Purchase Type')->constrained('types','id');
            $table->foreignId('vendor_id')->nullable()->comment('For Vendor / SUpplier')->constrained('customer_and_vendors','id');
            $table->foreignId('store')->nullable()->comment('For Vendor / SUpplier')->constrained('stores','id');
            $table->string('requested_by');
            $table->string('afe');
            $table->string('currency');
            $table->longText('Remarks');
            $table->date('date');
            $table->date('requisition_date');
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
