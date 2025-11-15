<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Manager;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run()
    {
        $managers = [
            [
                'id' => 1,
                'name' => 'Nguyễn Văn Quản Lý',
                'email' => 'manager1@gmail.com',
                'phone' => '0901111111',
                'password' => Hash::make('12345678'),
                'store_id' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Trần Thị Quản Lý',
                'email' => 'manager2@gmail.com',
                'phone' => '0902222222',
                'password' => Hash::make('12345678'),
                'store_id' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Lê Quản Lý',
                'email' => 'manager3@gmail.com',
                'phone' => '0903333333',
                'password' => Hash::make('12345678'),
                'store_id' => 3,
            ],
        ];

        foreach ($managers as $manager) {
            Manager::create($manager);
        }
    }
}
