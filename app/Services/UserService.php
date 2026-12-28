<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    /**
     * List non-trashed users with role relation and optional filters.
     *
     * @return Collection<int, User>
     */
    public function listUsers(?string $roleId = null, ?string $status = 'all'): Collection
    {
        $query = User::query()
            ->with('role')
            ->whereDoesntHave('role', fn ($q) => $q->where('slug', 'super-admin'))
            ->latest();

        if ($roleId !== null && $roleId !== '' && $roleId !== 'all') {
            $query->where('role_id', (int) $roleId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->get();
    }

    /**
     * Get active roles for dropdown selection.
     *
     * @return Collection<int, Role>
     */
    public function getActiveRoles(): Collection
    {
        return Role::query()
            ->where('is_active', true)
            ->where('slug', '!=', 'super-admin')
            ->orderBy('name')
            ->get();
    }

    /**
     * Create a new user.
     *
     * @param  array{name: string, email: string, phone?: ?string, role_id?: int|string|null, password: string, is_active?: bool}  $data
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role_id' => $data['role_id'] ?: null,
            'password' => $data['password'],
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
    }

    /**
     * Update an existing user.
     *
     * @param  array{name: string, email: string, phone?: ?string, role_id?: int|string|null, password?: ?string, is_active?: bool}  $data
     */
    public function updateUser(User $user, array $data): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role_id' => $data['role_id'] ?: null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return $user;
    }

    /**
     * Soft delete a user.
     */
    public function deleteUser(User $user): void
    {
        $user->delete();
    }
}
