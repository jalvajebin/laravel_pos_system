<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Course;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            LoginSeeder::class,
            RoleSeeder::class,
            Permissions::class,
            ModelHasRoleSeeder::class,
            RoleHasPermissionSeeder::class,
            CountrySeeder::class,
        ]);
    }
}
