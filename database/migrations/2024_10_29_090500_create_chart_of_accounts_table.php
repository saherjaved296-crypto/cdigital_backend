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
            $table->foreignId('company_id')->comment('company')->constrained('companies','id');
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts','id');
            $table->foreignId('account_type_id')->nullable()->comment('type')->constrained('types','id');
            $table->foreignId('account_nature_id')->nullable()->comment('table=>types,name=>nature')->constrained('types','id');
            $table->foreignId('account_category_id')->nullable()->comment('type')->constrained('types','id');
            $table->foreignId('link_with')->nullable()->comment('table=>types,name=>link to type')->constrained('types','id');
            $table->enum('type',['GROUP','DETAIL']);
            $table->string('name');
            $table->string('account_number')->unique();
            $table->integer('number');
            $table->tinyInteger('level')->default(1);
            $table->boolean('open_item')->default(1);
            $table->boolean('is_active')->default(1);
            $table->boolean('allow_negative_balance')->default(1);
            $table->boolean('extention')->default(1);
            $table->integer('credit_days')->default(0);
            $table->decimal('credit_limit', 20, 2)->default(0);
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
