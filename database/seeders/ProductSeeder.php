<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Cà phê sữa đá',
            'description' => 'Hương vị cà phê truyền thống pha cùng sữa đặc, thơm ngon, đậm đà.',
            'price' => 35000,
            'image_url' => 'https://tse1.mm.bing.net/th/id/OIP.ERGpFPQj-JF9x6bEmv4G9AHaHa?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3',
        ]);
        Product::create([
            'name' => 'Trà đào cam sả',
            'description' => 'Trà đào kết hợp với cam, sả tươi mát, vị dịu nhẹ và sảng khoái.',
            'price' => 45000,
            'image_url' => 'https://th.bing.com/th/id/OIP.CEKe0HzeyCTCK35oRx0DAwHaE8?o=7&cb=ucfimg2rm=3&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3',
        ]);
        Product::create([
            'name' => 'Bạc xỉu nóng',
            'description' => 'Sự pha trộn tuyệt vời giữa cà phê và sữa tươi, thích hợp những ngày se lạnh.',
            'price' => 39000,
            'image_url' => 'https://th.bing.com/th/id/OIP.DtMFJrQY6UUq8OXSxg_ivAHaHa?o=7&cb=ucfimg2rm=3&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3',
        ]);
    }
}
