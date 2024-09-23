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
        Schema::create('application_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('phone_no');
            $table->string('footer_text');
            $table->integer('default_currency');
            $table->string('default_email');
            $table->integer('default_warehouse');
            $table->integer('default_customer');
            $table->integer('country');
            $table->string('state');
            $table->string('city');
            $table->string('postal_code');
            $table->integer('date_formate');
            $table->string('address');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('application_settings');
    }
};
