<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    private const CORE_ROLES = [
        'Super Admin',
        'Admin',
        'Project Manager',
        'Developer',
        'Finance',
        'Content Editor',
    ];

    public function index(Request $request)
    {
        abort_unless($request->user()->can('manage roles') || $request->user()->can('view users'), 403);

        $roles = Role::with('permissions')->get()->map(function (Role $role) {
            $role->users_count = User::role($role->name)->count();
            $role->is_core = in_array($role->name, self::CORE_ROLES, true);
            return $role;
        });

        $groupedPermissions = $this->getGroupedPermissions();

        return view('admin.roles.index', compact('roles', 'groupedPermissions'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('manage roles'), 403);

        $groupedPermissions = $this->getGroupedPermissions();
        return view('admin.roles.create', compact('groupedPermissions'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('manage roles'), 403);

        $validated = $request->validate([
            'name'          => 'required|string|max:100|unique:roles,name',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create([
            'name'       => $validated['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        ActivityLogger::log('role.created', "Role '{$role->name}' dibuat dengan " . count($validated['permissions'] ?? []) . " permission");

        return redirect()->route('admin.roles.index')->with('success', "Role '{$role->name}' berhasil dibuat.");
    }

    public function edit(Request $request, Role $role)
    {
        abort_unless($request->user()->can('manage roles'), 403);

        $role->load('permissions');
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $groupedPermissions = $this->getGroupedPermissions();
        $isCore = in_array($role->name, self::CORE_ROLES, true);

        return view('admin.roles.edit', compact('role', 'rolePermissions', 'groupedPermissions', 'isCore'));
    }

    public function update(Request $request, Role $role)
    {
        abort_unless($request->user()->can('manage roles'), 403);

        $isCore = in_array($role->name, self::CORE_ROLES, true);

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        if (!$isCore) {
            $role->update(['name' => $validated['name']]);
        }

        // Super Admin always retains all permissions
        if ($role->name === 'Super Admin') {
            $role->syncPermissions(Permission::all());
        } else {
            $role->syncPermissions($validated['permissions'] ?? []);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        ActivityLogger::log('role.updated', "Permission pada role '{$role->name}' diperbarui");

        return redirect()->route('admin.roles.index')->with('success', "Role '{$role->name}' dan permission-nya berhasil diperbarui.");
    }

    public function destroy(Request $request, Role $role)
    {
        abort_unless($request->user()->can('manage roles'), 403);

        if (in_array($role->name, self::CORE_ROLES, true)) {
            return back()->with('error', "Role baseline PRD '{$role->name}' tidak dapat dihapus.");
        }

        if (User::role($role->name)->count() > 0) {
            return back()->with('error', "Role '{$role->name}' masih digunakan oleh pengguna aktif dan tidak dapat dihapus.");
        }

        $name = $role->name;
        $role->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        ActivityLogger::log('role.deleted', "Role '{$name}' dihapus");

        return redirect()->route('admin.roles.index')->with('success', "Role '{$name}' berhasil dihapus.");
    }

    private function getGroupedPermissions(): array
    {
        $all = Permission::orderBy('name')->get();
        $groups = [
            'Dashboard & Sistem' => [],
            'CRM (Leads & Clients)' => [],
            'Sales & Delivery (Quotations, Orders, Projects)' => [],
            'Finance (Invoices, Payments, Expenses)' => [],
            'CMS (Services, Portfolio, Blog, Testimonial, FAQ)' => [],
            'Users, Roles & Settings' => [],
        ];

        foreach ($all as $perm) {
            $n = $perm->name;
            if (str_contains($n, 'lead') || str_contains($n, 'client')) {
                $groups['CRM (Leads & Clients)'][] = $perm;
            } elseif (str_contains($n, 'quotation') || str_contains($n, 'order') || str_contains($n, 'project') || str_contains($n, 'task')) {
                $groups['Sales & Delivery (Quotations, Orders, Projects)'][] = $perm;
            } elseif (str_contains($n, 'invoice') || str_contains($n, 'payment') || str_contains($n, 'expense') || str_contains($n, 'financial')) {
                $groups['Finance (Invoices, Payments, Expenses)'][] = $perm;
            } elseif (str_contains($n, 'service') || str_contains($n, 'portfolio') || str_contains($n, 'post') || str_contains($n, 'testimonial') || str_contains($n, 'faq') || str_contains($n, 'page') || str_contains($n, 'banner') || str_contains($n, 'media') || str_contains($n, 'menu')) {
                $groups['CMS (Services, Portfolio, Blog, Testimonial, FAQ)'][] = $perm;
            } elseif (str_contains($n, 'user') || str_contains($n, 'role') || str_contains($n, 'setting')) {
                $groups['Users, Roles & Settings'][] = $perm;
            } else {
                $groups['Dashboard & Sistem'][] = $perm;
            }
        }

        return $groups;
    }
}
