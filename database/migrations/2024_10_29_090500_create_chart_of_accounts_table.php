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
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->tinyInteger('level')->default(1);
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts','id');
            $table->foreignId('type_id')->nullable()->comment('type')->constrained('types','id');
            $table->foreignId('nature_id')->nullable()->comment('table=>types,name=>nature')->constrained('types','id');
            $table->foreignId('link_with')->nullable()->comment('table=>types,name=>link to type')->constrained('types','id');
            $table->foreignId('company_id')->nullable()->comment('company')->constrained('companies','id');
            $table->integer('credit_days')->default(0);
            $table->enum('open_item',['YES','NO'])->default('NO');
            $table->enum('allow_negative_balance',['YES','NO'])->default('NO');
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
        Schema::dropIfExists('chart_of_accounts');
    }
};
