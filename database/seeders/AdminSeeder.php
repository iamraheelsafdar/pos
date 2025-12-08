<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;
use App\Models\Shop;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'admin',
            ]
        );

        $managerRole = Role::firstOrCreate(
            ['name' => 'manager'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'manager',
            ]
        );

        $cashierRole = Role::firstOrCreate(
            ['name' => 'cashier'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'cashier',
            ]
        );

        // Create admin user first (temporarily without shop)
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

        // Create default shop with admin as organizer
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

        // Update admin user with shop_id
        if (!$admin->shop_id) {
            $admin->update(['shop_id' => $shop->id]);
        }

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@pos.com');
        $this->command->info('Password: password123');
    }
}
