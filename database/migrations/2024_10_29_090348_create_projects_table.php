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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id');
            $table->string('name');
            $table->string('code');
            $table->string('po_no')->nullable();
            $table->string('budget')->nullable();
            $table->longText('description');
            $table->string('client_type')->nullable();
            $table->string('department')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('status')->default('active');
            $table->date('po_date')->nullable();
            $table->date('date_of_creation')->nullable();
            $table->date('date_of_approval')->nullable();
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
        Schema::dropIfExists('projects');
    }
};
