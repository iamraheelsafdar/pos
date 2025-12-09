<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;
use App\Models\Shop;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get or create roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['id' => (string) Str::uuid(), 'name' => 'admin']
        );

        $managerRole = Role::firstOrCreate(
            ['name' => 'manager'],
            ['id' => (string) Str::uuid(), 'name' => 'manager']
        );

        $cashierRole = Role::firstOrCreate(
            ['name' => 'cashier'],
            ['id' => (string) Str::uuid(), 'name' => 'cashier']
        );

        // Get or create shop
        $shop = Shop::first();
        if (!$shop) {
            // Create admin first
            $admin = User::firstOrCreate(
                ['email' => 'admin@pos.com'],
                [
                    'id' => (string) Str::uuid(),
                    'name' => 'Admin User',
                    'email' => 'admin@pos.com',
                    'password' => Hash::make('password123'),
                    'role_id' => $adminRole->id,
                    'email_verified_at' => now(),
                ]
            );

            // Create shop
            $shop = Shop::firstOrCreate(
                ['name' => 'Main Shop'],
                [
                    'id' => (string) Str::uuid(),
                    'organizer_id' => $admin->id,
                    'name' => 'Main Shop',
                    'status' => 'active',
                    'address' => '123 Main Street',
                    'phone' => '+1234567890',
                ]
            );

            // Update admin with shop_id
            if (!$admin->shop_id) {
                $admin->update(['shop_id' => $shop->id]);
            }
        }

        // Create Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@pos.com'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Manager User',
                'email' => 'manager@pos.com',
                'password' => Hash::make('password123'),
                'role_id' => $managerRole->id,
                'shop_id' => $shop->id,
                'email_verified_at' => now(),
            ]
        );

        // Create Cashier
        $cashier = User::firstOrCreate(
            ['email' => 'cashier@pos.com'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Cashier User',
                'email' => 'cashier@pos.com',
                'password' => Hash::make('password123'),
                'role_id' => $cashierRole->id,
                'shop_id' => $shop->id,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Users created successfully!');
        $this->command->info('Admin - Email: admin@pos.com, Password: password123');
        $this->command->info('Manager - Email: manager@pos.com, Password: password123');
        $this->command->info('Cashier - Email: cashier@pos.com, Password: password123');
    }
}

