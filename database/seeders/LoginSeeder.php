<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'flyoverindvisa@gmail.com',
            'password' => Hash::make('FlyoveR@1239189'),
            'phone' => '+91 8921993367',
            'role_id' => 1,
            'status' => 1,
            'is_admin' => 1,
            'image' => 'adminprofile.jpg',
        ]);
    }
}
