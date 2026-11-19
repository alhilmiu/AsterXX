<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view users'), 403);

        $query = User::with('roles');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $roleName = $request->role;
            $query->whereHas('roles', function ($rq) use ($roleName) {
                $rq->where('name', $roleName);
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->is_active);
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::withCount('permissions')->get();
        $totalPermissions = Permission::count();

        return view('admin.users.index', compact('users', 'roles', 'totalPermissions'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create users'), 403);

        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create users'), 403);

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|max:190|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|exists:roles,name',
            'is_active' => 'nullable|boolean',
        ]);

        // Only Super Admin can assign Super Admin role
        if ($validated['role'] === 'Super Admin' && !$request->user()->hasRole('Super Admin')) {
            return back()->withErrors(['role' => 'Hanya Super Admin yang dapat menetapkan role Super Admin.'])->withInput();
        }

        $user = User::create([
            'name'      => strtolower($validated['name']) === $validated['name'] ? ucwords($validated['name']) : $validated['name'],
            'email'     => strtolower($validated['email']),
            'password'  => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->syncRoles([$validated['role']]);

        ActivityLogger::log('user.created', "Pengguna internal '{$user->name}' ({$user->email}) dengan role {$validated['role']} dibuat", $user);

        return redirect()->route('admin.users.index')->with('success', "Pengguna '{$user->name}' berhasil ditambahkan.");
    }

    public function show(Request $request, User $user)
    {
        return redirect()->route('admin.users.edit', $user);
    }

    public function edit(Request $request, User $user)
    {
        abort_unless($request->user()->can('edit users'), 403);

        $user->load('roles');
        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($request->user()->can('edit users'), 403);

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => 'nullable|string|min:8|confirmed',
            'role'      => 'required|exists:roles,name',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validated['role'] === 'Super Admin' && !$request->user()->hasRole('Super Admin')) {
            return back()->withErrors(['role' => 'Hanya Super Admin yang dapat menetapkan role Super Admin.'])->withInput();
        }

        // Prevent demoting or deactivating the last active Super Admin
        $isCurrentlySuperAdmin = $user->hasRole('Super Admin');
        $activeSuperAdminCount = User::role('Super Admin')->where('is_active', true)->count();

        if ($isCurrentlySuperAdmin && $activeSuperAdminCount <= 1) {
            if ($validated['role'] !== 'Super Admin') {
                return back()->with('error', 'Tidak dapat mengubah role dari satu-satunya Super Admin aktif.');
            }
            if (!$request->boolean('is_active', false)) {
                return back()->with('error', 'Tidak dapat menonaktifkan satu-satunya akun Super Admin aktif.');
            }
        }

        $old = $user->only(['name', 'email', 'is_active']);

        $updateData = [
            'name'      => $validated['name'],
            'email'     => strtolower($validated['email']),
            'is_active' => $request->boolean('is_active', false),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        $user->syncRoles([$validated['role']]);

        ActivityLogger::log(
            'user.updated',
            "Pengguna '{$user->name}' diperbarui (Role: {$validated['role']})",
            $user,
            $old,
            $user->only(['name', 'email', 'is_active'])
        );

        return redirect()->route('admin.users.index')->with('success', "Data pengguna '{$user->name}' berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user)
    {
        abort_unless($request->user()->can('delete users'), 403);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasRole('Super Admin') && User::role('Super Admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya akun Super Admin.');
        }

        $name = $user->name;
        $user->update(['is_active' => false]);
        $user->delete();

        ActivityLogger::log('user.deleted', "Akun pengguna '{$name}' dinonaktifkan dan diarsipkan", $user);

        return redirect()->route('admin.users.index')->with('success', "Akun pengguna '{$name}' berhasil diarsipkan.");
    }
}
