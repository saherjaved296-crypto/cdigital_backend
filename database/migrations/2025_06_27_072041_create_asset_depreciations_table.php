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
        Schema::create('asset_depreciations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->cascadeOnDelete();
            $table->foreignId('asset_account_id')->nullable()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->date('date');
            $table->date('from_date');
            $table->date('to_date');
            $table->string('code');
            $table->enum('asset_type',['VEHICLE','OTHER']);
            $table->enum('status',['PENDING','POSTED','REJECTED'])->default('PENDING');
            $table->text('description')->nullable();
            $table->integer('number')->default(0);
            $table->date('approvel_date')->nullable();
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
        Schema::dropIfExists('asset_depreciations');
    }
};
