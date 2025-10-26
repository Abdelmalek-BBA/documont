<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            'create documents',
            'edit documents',
            'delete documents',
            'view documents',
            'create categories',
            'edit categories',
            'delete categories',
            'view categories',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign existing permissions
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo($permissions);

        $role = Role::create(['name' => 'user']);
        $role->givePermissionTo(['view documents', 'view categories']);
    }
}

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;

// class RoleAndPermissionSeeder extends Seeder
// {
//     public function run()
//     {
//         // Create permissions
//         Permission::create(['name' => 'create documents']);
//         Permission::create(['name' => 'edit documents']);
//         Permission::create(['name' => 'delete documents']);
//         Permission::create(['name' => 'view documents']);

//         Permission::create(['name' => 'create categories']);
//         Permission::create(['name' => 'edit categories']);
//         Permission::create(['name' => 'delete categories']);
//         Permission::create(['name' => 'view categories']);

//         // Create roles and assign permissions
//         $adminRole = Role::create(['name' => 'admin']);
//         $adminRole->givePermissionTo(['create documents', 'edit documents', 'delete documents', 'view documents']);
//         $adminRole->givePermissionTo(['create categories', 'edit categories', 'delete categories', 'view categories']);

        

//         $userRole = Role::create(['name' => 'user']);
//         $userRole->givePermissionTo(['view documents', 'view categories']);
//     }
// }