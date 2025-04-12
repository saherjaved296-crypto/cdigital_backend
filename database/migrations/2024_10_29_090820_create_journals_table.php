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
        Schema::create('journals', function (Blueprint $table) {
            $table->id();

            $table->string('jv_no')->unique();
            $table->string('date');
            $table->string('ref_no')->nullable();
            $table->longText('description');
            $table->enum('jv_type',['JV','JVCHIF'])->comment('for jv and jv chief vouchers')->default('JV');
            $table->enum('status',['UNAPPROVED','APPROVED','RECHECK','REJECTED'])->default('UNAPPROVED');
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
        Schema::dropIfExists('journals');
    }
};
