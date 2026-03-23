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
        $rolePages = [
            'categories', 'products', 'unit', 'brand',
            'print-barcode', 'quotations', 'purchases', 'sales',
            'expenses', 'suppliers', 'customers', 'user', 'reports', 
            'country', 'warehouse', 'currency', 'role-permission', 'settings'
        ];

        $permissions = ['view', 'create', 'edit', 'delete'];

        foreach ($rolePages as $page) {
            foreach ($permissions as $permission) {
                Permission::updateOrCreate([
                    'name' => strtolower($page) . '-' . $permission,
                    'guard_name' => 'web',
                ]);
            }
        }
    }
}
