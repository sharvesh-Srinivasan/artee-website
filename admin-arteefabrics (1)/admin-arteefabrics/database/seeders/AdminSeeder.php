<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Create the super admin role if it doesn't exist
        $superAdminRole = Role::firstOrCreate(['name' => 'super admin']);

        // Create the admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('password'), // Change this to a secure password!
                'is_blocked' => false,
            ]
        );

        // Assign the super admin role (which has all permissions)
        $admin->assignRole($superAdminRole);

        // Also create a regular admin user for testing
        $regularAdmin = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'username' => 'manager',
                'password' => Hash::make('password'),
                'is_blocked' => false,
            ]
        );

        // Assign the admin role (limited permissions)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $regularAdmin->assignRole($adminRole);

        echo "Admin users created successfully!\n";
        echo "Super Admin: admin@example.com / password\n";
        echo "Regular Admin: manager@example.com / password\n";
    }
}