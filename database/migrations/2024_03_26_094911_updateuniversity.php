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
        Schema::table('universities', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('location')->nullable()->after('description');
            $table->string('latitude')->nullable()->after('location');
            $table->string('longitude')->nullable()->after('latitude');
            $table->integer('status')->default(1)->after('longitude');
            $table->integer('is_popular')->dafault(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('location');
            $table->dropColumn('latitude');
            $table->dropColumn('longitude');
            $table->dropColumn('status');
            $table->dropColumn('is_popular');
        });
    }
};
