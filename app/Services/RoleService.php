<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class RoleService
{
    /**
     * Get non-trashed roles, optionally filtered by active status.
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
     * Create a new role with an auto-generated unique slug.
     *
     * @param  array{name: string, is_active?: bool}  $data
     */
    public function createRole(array $data): Role
    {
        return Role::create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
    }

    /**
     * Update an existing role and regenerate its unique slug.
     *
     * @param  array{name: string, is_active?: bool}  $data
     */
    public function updateRole(Role $role, array $data): Role
    {
        $role->update([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name'], $role->id),
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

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
