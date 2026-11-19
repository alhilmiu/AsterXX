<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters — seeders with dependencies come after their dependencies.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,  // Must run first (admin user needs roles)
            AdminUserSeeder::class,
            ExpenseCategorySeeder::class,
            SiteSettingsSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('🚀 AsterX Solution database seeded successfully!');
    }
}
