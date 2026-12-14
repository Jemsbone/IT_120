<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\coffee_shop_admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeds the default COFFEE ADMIN account so admin registration is not needed.
     */
    public function run(): void
    {
        coffee_shop_admin::updateOrCreate(
            ['admin_email' => 'admin@gmail.com'],
            [
                'admin_name' => 'COFFEE ADMIN',
                'admin_password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin account seeded successfully!');
        $this->command->info('Name: COFFEE ADMIN | Email: admin@gmail.com | Password: password123');
    }
}
