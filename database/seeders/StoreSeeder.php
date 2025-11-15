<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;

class StoreSeeder extends Seeder
{
    public function run()
    {
        Store::updateOrCreate(
            ['address' => '123 Lý Thường Kiệt, Hà Nội'],
            ['name' => 'AM Coffee Hà Nội', 'address' => '123 Lý Thường Kiệt, Hà Nội']
        );
        Store::updateOrCreate(
            ['address' => '45 Lê Lợi, Quận 1, TP.HCM'],
            ['name' => 'AM Coffee Sài Gòn', 'address' => '45 Lê Lợi, Quận 1, TP.HCM']
        );
        Store::updateOrCreate(
            ['address' => '59 Lê Duẩn, Đà Nẵng'],
            ['name' => 'AM Coffee Đà Nẵng', 'address' => '59 Lê Duẩn, Đà Nẵng']
        );
    }
}