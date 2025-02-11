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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('university_id');
            $table->string('name');
            $table->string('stream');
            $table->string('type');
            $table->string('duration');
            $table->date('start_date');
            $table->decimal('total_fee', 14, 2);
            $table->longText('eligibility_criteria');
            $table->tinyInteger('is_popular');
            $table->longText('visa_process')->nullable();
            $table->longText('application_process')->nullable();
            $table->longText('description')->nullable();
            $table->longText('requierd_documents')->nullable();
            $table->longText('services')->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->string('url')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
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
        Schema::dropIfExists('courses');
    }
};
