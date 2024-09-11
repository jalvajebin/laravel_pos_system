<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('facilities')->insert([
            ['title' => 'Books', 'icon' => asset('admin/icons/book.svg')],
            ['title' => 'Coffee', 'icon' => asset('admin/icons/coffee.svg')],
            ['title' => 'College Bus', 'icon' => asset('admin/icons/bus.svg')],
            ['title' => 'Computer Lab', 'icon' => asset('admin/icons/lab.svg')],
            ['title' => 'Library', 'icon' => asset('admin/icons/book.svg')],
            ['title' => 'Parking', 'icon' => asset('admin/icons/parking.svg')],
            ['title' => 'Sports', 'icon' => asset('admin/icons/sports.svg')],
            ['title' => 'Stage', 'icon' => asset('admin/icons/sports.svg')],
            ['title' => 'Student Union', 'icon' => asset('admin/icons/student_union.svg')],
            ['title' => 'Wifi', 'icon' => asset('admin/icons/wifi.svg')],
        ]);
    }
}
