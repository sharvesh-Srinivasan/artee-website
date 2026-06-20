<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            // Dashboard
            'view dashboard',

            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            'block users',

            // Product Management
            'view products',
            'create products',
            'edit products',
            'delete products',

            // Category Management
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Order Management
            'view orders',
            'edit orders',
            'delete orders',
            'update order status',

            // SEO Management
            'view seo',
            'create seo',
            'edit seo',
            'delete seo',

            // Hero Slider Management
            'view hero sliders',
            'create hero sliders',
            'edit hero sliders',
            'delete hero sliders',

            // Shipping Management
            'view shipping zones',
            'create shipping zones',
            'edit shipping zones',
            'delete shipping zones',

            // Role & Permission Management
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'assign roles',

            // Blog Post Management
            'view blog posts',
            'create blog posts',
            'edit blog posts',
            'delete blog posts',

            // Blog Category Management
            'view blog categories',
            'create blog categories',
            'edit blog categories',
            'delete blog categories',

            // Review Management
            'view reviews',
            'create reviews',
            'edit reviews',
            'delete reviews',
            'manage reviews',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $editor = Role::firstOrCreate(['name' => 'editor']);

        // Assign all permissions to super admin
        $superAdmin->givePermissionTo(Permission::all());

        // Assign permissions to admin (everything except role management)
        $adminPermissions = Permission::whereNotIn('name', [
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'assign roles',
        ])->get();
        $admin->givePermissionTo($adminPermissions);

        // Assign limited permissions to manager
        $managerPermissions = Permission::whereIn('name', [
            'view dashboard',
            'view users',
            'view products',
            'view categories',
            'view orders',
            'update order status',
            'view seo',
            'view hero sliders',
            'view shipping zones',
        ])->get();
        $manager->givePermissionTo($managerPermissions);

        // Assign basic permissions to editor
        $editorPermissions = Permission::whereIn('name', [
            'view dashboard',
            'view products',
            'view categories',
            'view orders',
        ])->get();
        $editor->givePermissionTo($editorPermissions);

        // Assign super admin role to the first user (if exists)
        $firstUser = User::first();
        if ($firstUser) {
            $firstUser->assignRole('super admin');
        }
    }
}