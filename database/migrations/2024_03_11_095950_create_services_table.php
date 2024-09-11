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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('slug')->unique()->nullable();
            $table->unsignedBigInteger('country_id');
            $table->longText('service_description')->nullable();
            $table->longText('service_address')->nullable();
            $table->string('service_phone')->nullable();
            $table->string('service_email')->nullable();
            $table->tinyInteger('status');
            $table->longText('service_policy')->nullable();
            $table->longText('gender_preferences')->nullable();
            $table->string('type')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('services');
    }
};
