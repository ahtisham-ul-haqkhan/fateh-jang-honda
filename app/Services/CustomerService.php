<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

class CustomerService
{
    /**
     * List non-trashed customers, optionally filtered by active status.
     *
     * @return Collection<int, Customer>
     */
    public function listCustomers(?string $status = 'all'): Collection
    {
        $query = Customer::query()->latest();

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->get();
    }

    /**
     * Create a new customer.
     *
     * @param  array{name: string, phone: string, cnic?: ?string, email?: ?string, address?: ?string, is_active?: bool}  $data
     */
    public function createCustomer(array $data): Customer
    {
        return Customer::create([
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'cnic' => filled($data['cnic'] ?? null) ? trim($data['cnic']) : null,
            'email' => filled($data['email'] ?? null) ? trim($data['email']) : null,
            'address' => filled($data['address'] ?? null) ? trim($data['address']) : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
    }

    /**
     * Update an existing customer.
     *
     * @param  array{name: string, phone: string, cnic?: ?string, email?: ?string, address?: ?string, is_active?: bool}  $data
     */
    public function updateCustomer(Customer $customer, array $data): Customer
    {
        $customer->update([
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'cnic' => filled($data['cnic'] ?? null) ? trim($data['cnic']) : null,
            'email' => filled($data['email'] ?? null) ? trim($data['email']) : null,
            'address' => filled($data['address'] ?? null) ? trim($data['address']) : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return $customer;
    }

    /**
     * Soft delete a customer.
     */
    public function deleteCustomer(Customer $customer): void
    {
        $customer->delete();
    }
}
