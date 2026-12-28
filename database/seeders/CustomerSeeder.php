<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Hamza Tariq',
                'phone' => '0300-5512890',
                'cnic' => '37102-4512890-1',
                'email' => 'hamza.tariq@example.com',
                'address' => 'Main Bazar, Fateh Jang',
                'is_active' => true,
            ],
            [
                'name' => 'Saadullah Khan',
                'phone' => '0333-9182734',
                'cnic' => '37102-9182734-3',
                'email' => null,
                'address' => 'Kohat Road, Fateh Jang',
                'is_active' => true,
            ],
            [
                'name' => 'Zeeshan Malik',
                'phone' => '0312-4409821',
                'cnic' => '37102-4409821-5',
                'email' => 'zeeshan.malik@example.com',
                'address' => 'Gali Jagir, Fateh Jang',
                'is_active' => true,
            ],
            [
                'name' => 'Adnan Qureshi',
                'phone' => '0345-8821094',
                'cnic' => '37102-8821094-7',
                'email' => null,
                'address' => 'Basti Qureshi, Fateh Jang',
                'is_active' => true,
            ],
            [
                'name' => 'Kamran Ali',
                'phone' => '0301-7745123',
                'cnic' => '37102-7745123-9',
                'email' => 'kamran.ali@example.com',
                'address' => 'Rawalpindi Road, Fateh Jang',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::withTrashed()->updateOrCreate(
                ['phone' => $customer['phone']],
                $customer
            );
        }
    }
}
