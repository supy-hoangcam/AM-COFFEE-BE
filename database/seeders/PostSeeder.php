<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run()
    {
        Post::create([
            'title' => 'Thưởng thức cà phê sữa đá chuẩn vị Việt',
            'content' => 'Hãy ghé AM Coffee Hà Nội để trải nghiệm cà phê sữa đá đậm đà chỉ 35.000đ, khuyến mãi lên đến 10%.',
            'product_id' => 1,
            'author_id' => 'Lê Thị Thu An',
            'store_id' => 1,
            'status' => 'posted',
        ]);
        Post::create([
            'title' => 'Trà đào cam sả tươi mát cho hè này!',
            'content' => 'Đến AM Coffee Đà Nẵng, nhận ngay ly trà đào cam sả với giá chỉ 45.000đ, ưu đãi mua 2 tặng 1 cho khách hàng mới!',
            'product_id' => 2,
            'author_id' => 'Nguyễn Minh Quân',
            'store_id' => 3,
            'status' => 'posted',
        ]);
        Post::create([
            'title' => 'Ưu đãi bạc xỉu nóng tại AM Coffee Sài Gòn',
            'content' => 'Từ nay đến hết tuần, Bạc xỉu nóng giảm 20%. Thưởng thức vị thơm ngậy trong không gian hiện đại!',
            'product_id' => 3,
            'author_id' => 'Phạm Hoàng Hải',
            'store_id' => 2,
            'status' => 'pending',
        ]);
    }
}
