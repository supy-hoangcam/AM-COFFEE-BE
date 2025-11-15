<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 10; $i++) {
            $email = $i === 1 ? 'admin@gmail.com' : "admin{$i}@gmail.com";
            $passwordPlain = '12345678';
            
            Admin::create([
                'email' => $email,
                'password' => Hash::make($passwordPlain),
            ]);
        }
    }
}
