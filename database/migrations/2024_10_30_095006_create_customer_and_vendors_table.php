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
        Schema::create('customer_and_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chart_of_account_id')->nullable()->unique()->constrained('chart_of_accounts','id')->cascadeOnDelete();
            $table->string('name');
            $table->longText('management_notes')->nullable();
            $table->longText('address');
            $table->string('contact_person');
            $table->text('telephone_no');
            $table->string('ntn_no')->nullable();
            $table->string('designation')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->nullable();
            $table->enum('type',['VENDOR','CUSTOMER']);
            $table->foreignId('country_id')->nullable()->constrained('demographies','id');
            $table->foreignId('city_id')->nullable()->constrained('demographies','id');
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
        Schema::dropIfExists('customer_and_vendors');
    }
};
