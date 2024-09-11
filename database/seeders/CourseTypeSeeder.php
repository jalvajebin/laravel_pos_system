<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('course_types')->insert([
            'name' => 'UG',
        ]);
        DB::table('course_types')->insert([
            'name' => 'PG',
        ]);
        DB::table('course_types')->insert([
            'name' => 'M.Phil',
        ]);
        DB::table('course_types')->insert([
            'name' => 'Phd',
        ]);
        DB::table('course_types')->insert([
            'name' => 'Diploma',
        ]);
        DB::table('course_types')->insert([
            'name' => 'Masters',
        ]);
    }
}
