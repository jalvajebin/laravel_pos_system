<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('country_name')->nullable();
            $table->string('country_code')->nullable();
            $table->longText('country_description')->nullable();
            $table->longText('visa_requirements_description')->nullable();
            $table->string('currency')->nullable();
            $table->integer('status')->default(1);
            $table->string('slug')->unique()->nullable();
            $table->unsignedBigInteger('created_by')->default(1)->nullable();
            $table->unsignedBigInteger('updated_by')->default(1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('countries');
    }
};
