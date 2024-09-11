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
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            RoleSeeder::class,
            Permissions::class,
            ModelHasRoleSeeder::class,
            RoleHasPermissionSeeder::class,
            CountrySeeder::class,
            CourseTypeSeeder::class,
            IntakeSeeder::class,
            UniversitySeeder::class,
            LoginSeeder::class,
            PrivacyPolicySeeder::class,
        ]);
    }
}
