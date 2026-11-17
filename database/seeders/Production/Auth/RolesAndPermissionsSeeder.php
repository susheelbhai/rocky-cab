<?php

namespace Database\Seeders\Production\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Permission::insert($permissions);
        Role::insert($roles);
        DB::table('role_has_permissions')->insert($role_has_permissions);
        DB::table('model_has_roles')->insert($model_has_roles);
        DB::table('model_has_permissions')->insert($model_has_permissions);
    }
}
