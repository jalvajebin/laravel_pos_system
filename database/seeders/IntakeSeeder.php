<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntakeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('intakes')->insert([
            'month' => 'January',
        ]);
        DB::table('intakes')->insert([
            'month' => 'February',
        ]);
        DB::table('intakes')->insert([
            'month' => 'March',
        ]);
        DB::table('intakes')->insert([
            'month' => 'April',
        ]);
        DB::table('intakes')->insert([
            'month' => 'May',
        ]);
        DB::table('intakes')->insert([
            'month' => 'June',
        ]);
        DB::table('intakes')->insert([
            'month' => 'July',
        ]);
        DB::table('intakes')->insert([
            'month' => 'August',
        ]);
        DB::table('intakes')->insert([
            'month' => 'September',
        ]);
        DB::table('intakes')->insert([
            'month' => 'October',
        ]);
        DB::table('intakes')->insert([
            'month' => 'November',
        ]);
        DB::table('intakes')->insert([
            'month' => 'December',
        ]);
    }
}
