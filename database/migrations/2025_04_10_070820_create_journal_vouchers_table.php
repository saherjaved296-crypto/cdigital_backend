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
        Schema::create('journal_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects','id')->cascadeOnDelete();
            $table->string('code')->unique()->comment('JV-YY-XXXX');
            $table->string('date');
            $table->string('refrence_number')->nullable();
            $table->longText('description');
            $table->enum('type',['JOURNAL_VOUCHER','JOURNAL_VOUCHER_CHIEF']);
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
            $table->integer('number')->default(1);
            $table->date('approved_date')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users','id');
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
        Schema::dropIfExists('journal_vouchers');
    }
};
