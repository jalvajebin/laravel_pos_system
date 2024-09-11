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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('country_id')->nullable()->after('referred_by');
            $table->integer('marital_status')->nullable()->after('country_id');
            $table->string('state_id')->nullable()->after('marital_status');
            $table->string('dob')->nullable()->after('state_id');
            $table->integer('gender')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('marital_status');
            $table->dropColumn('state_id');
            $table->dropColumn('dob');
            $table->dropColumn('country_id');
            $table->dropColumn('gender');
        });
    }
};
