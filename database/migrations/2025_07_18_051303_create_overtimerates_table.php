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
        Schema::create('overtimerates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->decimal('local_night_rate', 20, 2)->nullable();
            $table->decimal('out_night_rate', 20, 2)->nullable();
            $table->decimal('out_station_rate', 20, 2)->nullable();
            $table->bigInteger('hours')->nullable();
            $table->decimal('hard_allowance_amount', 20, 2)->nullable();
            $table->decimal('ltr_amount', 20, 2)->nullable();
            $table->decimal('other_amount', 20, 2)->nullable();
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
        Schema::dropIfExists('overtimerates');
    }
};
