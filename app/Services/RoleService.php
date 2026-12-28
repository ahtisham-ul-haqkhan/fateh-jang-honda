<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Str;

class RoleService
{
    /**
     * Get non-trashed roles (excluding super-admin), optionally filtered by active status.
     *
     * @return Collection<int, Role>
     */
    public function listRoles(?string $status = 'all'): Collection
    {
        $query = Role::query()
            ->where('slug', '!=', 'super-admin')
            ->latest();

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->get();
    }

    /**
     * Get all permissions grouped by module name.
     *
     * @return SupportCollection<string, Collection<int, Permission>>
     */
    public function getGroupedPermissions(): SupportCollection
    {
        return Permission::query()
            ->orderBy('id')
            ->get()
            ->groupBy('module');
    }

    /**
     * Create a new role with an auto-generated unique slug and optional permissions.
     *
     * @param  array{name: string, is_active?: bool, permissions?: array<int, int|string>|null}  $data
     */
    public function createRole(array $data): Role
    {
        $role = Role::create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        if (array_key_exists('permissions', $data) && is_array($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }

    /**
     * Update an existing role, regenerate its unique slug, and sync permissions if provided.
     *
     * @param  array{name: string, is_active?: bool, permissions?: array<int, int|string>|null}  $data
     */
    public function updateRole(Role $role, array $data): Role
    {
        $role->update([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name'], $role->id),
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        if (array_key_exists('permissions', $data) && is_array($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }

    /**
     * Soft delete a role.
     */
    public function deleteRole(Role $role): void
    {
        $role->delete();
    }

    /**
     * Generate a unique slug from the given role name.
     */
    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Role::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
