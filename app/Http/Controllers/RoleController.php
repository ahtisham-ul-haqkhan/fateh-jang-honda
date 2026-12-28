<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    /**
     * Display a listing of roles.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $roles = $this->roleService->listRoles($status);

        return view('roles.index', compact('roles', 'status'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $groupedPermissions = auth()->user()?->isSuperAdmin()
            ? $this->roleService->getGroupedPermissions()
            : collect();

        return view('roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->user()?->isSuperAdmin()) {
            $payload['permissions'] = $validated['permissions'] ?? [];
        }

        $this->roleService->createRole($payload);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        abort_if($role->slug === 'super-admin', 404);

        $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
        $groupedPermissions = $isSuperAdmin ? $this->roleService->getGroupedPermissions() : collect();
        $rolePermissionIds = $isSuperAdmin ? $role->permissions()->pluck('permissions.id')->all() : [];

        return view('roles.edit', compact('role', 'groupedPermissions', 'rolePermissionIds'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->slug === 'super-admin', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->user()?->isSuperAdmin()) {
            $payload['permissions'] = $validated['permissions'] ?? [];
        }

        $this->roleService->updateRole($role, $payload);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Soft delete the specified role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->slug === 'super-admin', 404);

        $this->roleService->deleteRole($role);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
