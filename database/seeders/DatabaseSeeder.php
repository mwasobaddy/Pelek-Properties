<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // First run RolesAndPermissionsSeeder to create roles
        $this->call(RolesAndPermissionsSeeder::class);

        // Local demo accounts only. Set DEMO_ADMIN_PASSWORD in .env.
        // Never use these credentials in production.
        $adminUsers = [
            [
                'email' => 'admin@pelekproperties.co.ke',
                'name' => 'Admin User',
                'password' => env('DEMO_ADMIN_PASSWORD', 'ChangeMe123!'),
            ],
            [
                'email' => 'pelekproperties2025@gmail.com',
                'name' => 'Admin User',
                'password' => env('DEMO_ADMIN_PASSWORD', 'ChangeMe123!'),
            ],
        ];

        // Create admin users
        foreach ($adminUsers as $userData) {
            $admin = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => bcrypt($userData['password']),
                    'email_verified_at' => now(),
                ]
            );
            
            // Make sure each admin has the admin role
            $admin->assignRole('admin');
        }

        // Define remaining seeders to run
        $seeders = [
            PropertyTypeSeeder::class,
            AmenitySeeder::class,
            // PropertySeeder::class,
            // PropertySocialLinkSeeder::class,
            // AvailabilityCalendarSeeder::class,
            // PropertyManagementSeeder::class,
            // MaintenanceRecordSeeder::class, // Added MaintenanceRecordSeeder
            // ValuationSeeder::class, // Added ValuationSeeder
            // BlogPostSeeder::class,
        ];

        // Run all seeders in sequence
        foreach ($seeders as $seeder) {
            $this->call($seeder);
        }
    }
}
