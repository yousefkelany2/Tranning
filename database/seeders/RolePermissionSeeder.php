<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {

      /*   Permission::query()->delete();
        Role::query()->delete();
 */

        $permissions = [
            'create products',
            'update products',
            'update active',
            'update isdefault',
            'delete products',
            'view products',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'api',
            ]);
        }


        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'api',
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'api',
        ]);


        $adminRole->givePermissionTo(Permission::all());
        $userRole->givePermissionTo(['view products']);

       
        $user = User::first();
        if ($user) {
            $user->assignRole('admin');
        }
    }
}
