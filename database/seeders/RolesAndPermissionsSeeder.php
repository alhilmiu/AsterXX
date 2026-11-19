<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Roles:
     *  1. Super Admin   — full access, bypass all permission gates
     *  2. Admin         — full CMS + business management
     *  3. Project Manager — manage projects, tasks, updates
     *  4. Developer     — view/update own tasks
     *  5. Finance       — invoices, payments, expenses
     *  6. Content Editor — CMS only (services, portfolio, blog, etc.)
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ─────────────────────────────────────────────
        // Define permissions grouped by module
        // ─────────────────────────────────────────────
        $permissions = [
            // Dashboard
            'view dashboard',

            // Leads
            'view leads',
            'create leads',
            'edit leads',
            'delete leads',
            'assign leads',
            'convert leads',

            // Clients
            'view clients',
            'create clients',
            'edit clients',
            'delete clients',

            // Quotations
            'view quotations',
            'create quotations',
            'edit quotations',
            'delete quotations',
            'send quotations',
            'convert quotations',

            // Orders
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'cancel orders',

            // Projects
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            'manage project tasks',
            'override project progress',

            // Project Tasks
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'update task status',

            // Invoices
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'issue invoices',
            'cancel invoices',

            // Payments
            'view payments',
            'record payments',
            'verify payments',
            'reject payments',

            // Expenses
            'view expenses',
            'create expenses',
            'edit expenses',
            'delete expenses',
            'approve expenses',

            // Financial Reports
            'view financial reports',

            // Documents
            'view documents',
            'upload documents',
            'delete documents',

            // CMS - Services
            'view services',
            'create services',
            'edit services',
            'delete services',

            // CMS - Portfolio
            'view portfolio',
            'create portfolio',
            'edit portfolio',
            'delete portfolio',

            // CMS - Blog
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish posts',

            // CMS - Testimonials
            'view testimonials',
            'create testimonials',
            'edit testimonials',
            'delete testimonials',

            // CMS - FAQs
            'view faqs',
            'create faqs',
            'edit faqs',
            'delete faqs',

            // CMS - Pages & Banners
            'view pages',
            'create pages',
            'edit pages',
            'delete pages',
            'view banners',
            'create banners',
            'edit banners',
            'delete banners',

            // CMS - Media
            'view media',
            'upload media',
            'delete media',

            // CMS - Menus
            'manage menus',

            // Settings
            'view settings',
            'edit settings',

            // System - Users
            'view users',
            'create users',
            'edit users',
            'delete users',

            // System - Roles
            'manage roles',

            // Activity Logs
            'view activity logs',

            // Notifications
            'view notifications',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ─────────────────────────────────────────────
        // Create roles and assign permissions
        // ─────────────────────────────────────────────

        // 1. Super Admin — via Gate::before in AuthServiceProvider (bypass)
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        // Super Admin gets all permissions
        $superAdmin->syncPermissions(Permission::all());

        // 2. Admin
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'view dashboard',
            'view leads', 'create leads', 'edit leads', 'delete leads', 'assign leads', 'convert leads',
            'view clients', 'create clients', 'edit clients', 'delete clients',
            'view quotations', 'create quotations', 'edit quotations', 'delete quotations', 'send quotations', 'convert quotations',
            'view orders', 'create orders', 'edit orders', 'delete orders', 'cancel orders',
            'view projects', 'create projects', 'edit projects', 'delete projects', 'manage project tasks', 'override project progress',
            'view tasks', 'create tasks', 'edit tasks', 'delete tasks', 'update task status',
            'view invoices', 'create invoices', 'edit invoices', 'delete invoices', 'issue invoices', 'cancel invoices',
            'view payments', 'record payments', 'verify payments', 'reject payments',
            'view expenses', 'create expenses', 'edit expenses', 'delete expenses', 'approve expenses',
            'view financial reports',
            'view documents', 'upload documents', 'delete documents',
            'view services', 'create services', 'edit services', 'delete services',
            'view portfolio', 'create portfolio', 'edit portfolio', 'delete portfolio',
            'view posts', 'create posts', 'edit posts', 'delete posts', 'publish posts',
            'view testimonials', 'create testimonials', 'edit testimonials', 'delete testimonials',
            'view faqs', 'create faqs', 'edit faqs', 'delete faqs',
            'view pages', 'create pages', 'edit pages', 'delete pages',
            'view banners', 'create banners', 'edit banners', 'delete banners',
            'view media', 'upload media', 'delete media',
            'manage menus',
            'view settings', 'edit settings',
            'view users', 'create users', 'edit users',
            'view activity logs',
            'view notifications',
        ]);

        // 3. Project Manager
        $pm = Role::firstOrCreate(['name' => 'Project Manager', 'guard_name' => 'web']);
        $pm->syncPermissions([
            'view dashboard',
            'view leads',
            'view clients',
            'view quotations',
            'view orders',
            'view projects', 'edit projects', 'manage project tasks', 'override project progress',
            'view tasks', 'create tasks', 'edit tasks', 'delete tasks', 'update task status',
            'view invoices',
            'view expenses', 'create expenses', 'edit expenses',
            'view documents', 'upload documents',
            'view notifications',
        ]);

        // 4. Developer
        $developer = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $developer->syncPermissions([
            'view dashboard',
            'view projects',
            'view tasks', 'update task status',
            'view documents',
            'view notifications',
        ]);

        // 5. Finance
        $finance = Role::firstOrCreate(['name' => 'Finance', 'guard_name' => 'web']);
        $finance->syncPermissions([
            'view dashboard',
            'view clients',
            'view orders',
            'view invoices', 'create invoices', 'edit invoices', 'issue invoices', 'cancel invoices',
            'view payments', 'record payments', 'verify payments', 'reject payments',
            'view expenses', 'create expenses', 'edit expenses', 'approve expenses',
            'view financial reports',
            'view documents', 'upload documents',
            'view notifications',
        ]);

        // 6. Content Editor
        $editor = Role::firstOrCreate(['name' => 'Content Editor', 'guard_name' => 'web']);
        $editor->syncPermissions([
            'view dashboard',
            'view services', 'create services', 'edit services',
            'view portfolio', 'create portfolio', 'edit portfolio',
            'view posts', 'create posts', 'edit posts', 'publish posts',
            'view testimonials', 'create testimonials', 'edit testimonials',
            'view faqs', 'create faqs', 'edit faqs',
            'view pages', 'edit pages',
            'view banners', 'create banners', 'edit banners',
            'view media', 'upload media',
            'manage menus',
            'view notifications',
        ]);

        $this->command->info('✅ Roles and Permissions seeded successfully.');
        $this->command->info('   Roles: Super Admin, Admin, Project Manager, Developer, Finance, Content Editor');
        $this->command->info('   Permissions: ' . Permission::count() . ' permissions created.');
    }
}
