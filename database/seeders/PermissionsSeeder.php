<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create default permissions
        Permission::create(['name' => 'list allappdata']);
        Permission::create(['name' => 'view allappdata']);
        Permission::create(['name' => 'create allappdata']);
        Permission::create(['name' => 'update allappdata']);
        Permission::create(['name' => 'delete allappdata']);

        Permission::create(['name' => 'list areaspaces']);
        Permission::create(['name' => 'view areaspaces']);
        Permission::create(['name' => 'create areaspaces']);
        Permission::create(['name' => 'update areaspaces']);
        Permission::create(['name' => 'delete areaspaces']);

        Permission::create(['name' => 'list builds']);
        Permission::create(['name' => 'view builds']);
        Permission::create(['name' => 'create builds']);
        Permission::create(['name' => 'update builds']);
        Permission::create(['name' => 'delete builds']);

        Permission::create(['name' => 'list buildtypes']);
        Permission::create(['name' => 'view buildtypes']);
        Permission::create(['name' => 'create buildtypes']);
        Permission::create(['name' => 'update buildtypes']);
        Permission::create(['name' => 'delete buildtypes']);

        Permission::create(['name' => 'list clients']);
        Permission::create(['name' => 'view clients']);
        Permission::create(['name' => 'create clients']);
        Permission::create(['name' => 'update clients']);
        Permission::create(['name' => 'delete clients']);

        Permission::create(['name' => 'list complexes']);
        Permission::create(['name' => 'view complexes']);
        Permission::create(['name' => 'create complexes']);
        Permission::create(['name' => 'update complexes']);
        Permission::create(['name' => 'delete complexes']);

        Permission::create(['name' => 'list conditions']);
        Permission::create(['name' => 'view conditions']);
        Permission::create(['name' => 'create conditions']);
        Permission::create(['name' => 'update conditions']);
        Permission::create(['name' => 'delete conditions']);

        Permission::create(['name' => 'list designs']);
        Permission::create(['name' => 'view designs']);
        Permission::create(['name' => 'create designs']);
        Permission::create(['name' => 'update designs']);
        Permission::create(['name' => 'delete designs']);

        Permission::create(['name' => 'list floors']);
        Permission::create(['name' => 'view floors']);
        Permission::create(['name' => 'create floors']);
        Permission::create(['name' => 'update floors']);
        Permission::create(['name' => 'delete floors']);

        Permission::create(['name' => 'list notifications']);
        Permission::create(['name' => 'view notifications']);
        Permission::create(['name' => 'create notifications']);
        Permission::create(['name' => 'update notifications']);
        Permission::create(['name' => 'delete notifications']);

        Permission::create(['name' => 'list orders']);
        Permission::create(['name' => 'view orders']);
        Permission::create(['name' => 'create orders']);
        Permission::create(['name' => 'update orders']);
        Permission::create(['name' => 'delete orders']);

        Permission::create(['name' => 'list preferables']);
        Permission::create(['name' => 'view preferables']);
        Permission::create(['name' => 'create preferables']);
        Permission::create(['name' => 'update preferables']);
        Permission::create(['name' => 'delete preferables']);

        Permission::create(['name' => 'list receipts']);
        Permission::create(['name' => 'view receipts']);
        Permission::create(['name' => 'create receipts']);
        Permission::create(['name' => 'update receipts']);
        Permission::create(['name' => 'delete receipts']);

        Permission::create(['name' => 'list sketches']);
        Permission::create(['name' => 'view sketches']);
        Permission::create(['name' => 'create sketches']);
        Permission::create(['name' => 'update sketches']);
        Permission::create(['name' => 'delete sketches']);

        Permission::create(['name' => 'list allterms']);
        Permission::create(['name' => 'view allterms']);
        Permission::create(['name' => 'create allterms']);
        Permission::create(['name' => 'update allterms']);
        Permission::create(['name' => 'delete allterms']);

        // Create user role and assign existing permissions
        $currentPermissions = Permission::all();
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo($currentPermissions);

        // Create admin exclusive permissions
        Permission::create(['name' => 'list roles']);
        Permission::create(['name' => 'view roles']);
        Permission::create(['name' => 'create roles']);
        Permission::create(['name' => 'update roles']);
        Permission::create(['name' => 'delete roles']);

        Permission::create(['name' => 'list permissions']);
        Permission::create(['name' => 'view permissions']);
        Permission::create(['name' => 'create permissions']);
        Permission::create(['name' => 'update permissions']);
        Permission::create(['name' => 'delete permissions']);

        Permission::create(['name' => 'list users']);
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'create users']);
        Permission::create(['name' => 'update users']);
        Permission::create(['name' => 'delete users']);

        // Create admin role and assign all permissions
        $allPermissions = Permission::all();
        $adminRole = Role::create(['name' => 'super-admin']);
        $adminRole->givePermissionTo($allPermissions);

        $user = \App\Models\User::whereEmail('admin@admin.com')->first();

        if ($user) {
            $user->assignRole($adminRole);
        }
    }
}
