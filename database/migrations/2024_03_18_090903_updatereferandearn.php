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
        Schema::table('refer_earns', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('university_id')->nullable();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->string('referrel_code')->nullable();
            $table->integer("status")->default(1);
            $table->string('preferred_course',1055);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('refer_earns', function (Blueprint $table) {
            // $table->dropColumn('name');
            // $table->dropColumn('phone');
            // $table->dropColumn('email');
            // $table->dropColumn('country_id');
            // $table->dropColumn('university_id');
            // $table->dropColumn('course_id');
            // $table->dropColumn('referrel_code');
            // $table->dropColumn('status');
        });
    }
};
