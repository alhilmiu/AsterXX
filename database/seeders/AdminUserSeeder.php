<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@asterx.dev'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('AsterX@2024!'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('Super Admin');

        $this->command->info('✅ Admin user created: admin@asterx.dev');
        $this->command->warn('   ⚠  Ganti password sebelum deploy ke production!');
    }
}
