<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostStat;

class PostStatSeeder extends Seeder
{
    public function run(): void
    {
        PostStat::create([
            'post_id' => 1,
            'likes' => 80,
            'views' => 240,
            'updated_at' => now()->subDays(1),
        ]);
        PostStat::create([
            'post_id' => 2,
            'likes' => 65,
            'views' => 175,
            'updated_at' => now()->subHours(6),
        ]);
        PostStat::create([
            'post_id' => 3,
            'likes' => 120,
            'views' => 310,
            'updated_at' => now(),
        ]);
    }
}
