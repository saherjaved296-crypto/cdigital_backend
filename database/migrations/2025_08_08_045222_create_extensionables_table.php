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
        Schema::create('extensionables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies','id')->onDelete('cascade');
            $table->foreignId('extension_id')->nullable()->constrained('types','id');
            $table->foreignId('project_id')->nullable()->constrained('projects','id');
            $table->foreignId('project_site_id')->nullable()->constrained('sites','id');
            $table->morphs('extensionable');
            $table->decimal('amount', 20, 2);
            $table->date('date')->nullable();
            $table->string('km_quantity')->nullable();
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
        Schema::dropIfExists('extensionables');
    }
};
