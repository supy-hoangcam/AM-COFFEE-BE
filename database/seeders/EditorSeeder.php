<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Editor;
use Illuminate\Support\Facades\Hash;

class EditorSeeder extends Seeder
{
    public function run()
    {
        $editors = [
            [
                'id' => 1,
                'name' => 'Lê Thị Thu An',
                'email' => 'editor1@gmail.com',
                'phone' => '0901234567',
                'password' => Hash::make('12345678'),
                'store_id' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Nguyễn Minh Quân',
                'email' => 'editor2@gmail.com',
                'phone' => '0912345678',
                'password' => Hash::make('12345678'),
                'store_id' => 3,
            ],
            [
                'id' => 3,
                'name' => 'Phạm Hoàng Hải',
                'email' => 'editor3@gmail.com',
                'phone' => '0923456789',
                'password' => Hash::make('12345678'),
                'store_id' => 2,
            ],
        ];

        foreach ($editors as $editor) {
            Editor::create($editor);
        }
    }
}
