<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrivacyPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('term_and_conditions')->insert([
            'id'=>'1',
            'title' => 'title',
            'description' => 'description',
            'privacy_policy'=>'privacy_policy',
            'status' => '1',
  
        ]);
    }
}
