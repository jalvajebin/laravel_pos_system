<?php

use App\Models\Qualification;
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
        Schema::create('qualifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });


        Qualification::insert([
            ['name' => "10th Grade"],
            ['name' => "12th Grade"],
            ['name' => "Bachelor's Degree"],
            ['name' => "Master's Degree"],
            ['name' => "Doctorate or Professional Degree"],
            ['name' => 'other']
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qualifications');
    }
};
