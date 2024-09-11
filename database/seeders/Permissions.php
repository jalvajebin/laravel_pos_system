<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class Permissions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         
        $permissions = [
            'country-management-read',
            'country-management-add',
            'country-management-modify',
            'country-management-delete',

            'university-management-read',
            'university-management-add',
            'university-management-modify',
            'university-management-delete',

            'course-management-read',
            'course-management-add',
            'course-management-modify',
            'course-management-delete',

            'course-application-read',
            'course-application-add',
            'course-application-modify',
            'course-application-delete',

            'service-management-read',
            'service-management-add',
            'service-management-modify',
            'service-management-delete',

            'service-application-read',
            'service-application-add',
            'service-application-modify',
            'service-application-delete',

            'App-Customer-read',
            'App-Customer-add',
            'App-Customer-modify',
            'App-Customer-delete',

            'settings-read',
            'settings-add',
            'settings-modify',
            'settings-delete',

            'App-Banner-read',
            'App-Banner-add',
            'App-Banner-modify',
            'App-Banner-delete',

            'referral-earn-read',
            'referral-earn-add',
            'referral-earn-modify',
            'referral-earn-delete',

            'privacy-policy-read',
            'privacy-policy-add',
            'privacy-policy-modify',
            'privacy-policy-delete',

            'announcement-read',
            'announcement-add',
            'announcement-delete',

           
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
