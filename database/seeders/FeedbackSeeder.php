<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feedback;
use App\Models\User;

class FeedbackSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Lấy một số user để tạo feedback
        $users = User::take(5)->get();
        
        if ($users->count() > 0) {
            $feedbacks = [
                [
                    'user_id' => $users[0]->id,
                    'content' => 'Cà phê ở đây thật tuyệt vời! Hương vị đậm đà và phục vụ rất tận tình. Sẽ quay lại thường xuyên.',
                    'created_at' => now()->subDays(5)
                ],
                [
                    'user_id' => $users[1]->id ?? $users[0]->id,
                    'content' => 'Không gian quán rất ấm cúng, phù hợp để làm việc và gặp gỡ bạn bè. Đồ uống ngon, giá cả hợp lý.',
                    'created_at' => now()->subDays(3)
                ],
                [
                    'user_id' => $users[2]->id ?? $users[0]->id,
                    'content' => 'Latte ở đây là một trong những ly cà phê ngon nhất tôi từng thử. Cảm ơn AM Coffee đã mang đến trải nghiệm tuyệt vời!',
                    'created_at' => now()->subDays(2)
                ],
                [
                    'user_id' => $users[3]->id ?? $users[0]->id,
                    'content' => 'Nhân viên phục vụ rất thân thiện và chuyên nghiệp. Quán sạch sẽ, wifi mạnh. Rất hài lòng!',
                    'created_at' => now()->subDays(1)
                ],
                [
                    'user_id' => $users[4]->id ?? $users[0]->id,
                    'content' => 'Bánh ngọt ở đây cũng rất ngon, kết hợp hoàn hảo với cà phê. Đặc biệt là tiramisu, không thể bỏ qua!',
                    'created_at' => now()->subHours(12)
                ],
                [
                    'user_id' => $users[0]->id,
                    'content' => 'Địa điểm lý tưởng để hẹn hò và tám chuyện. Âm nhạc nhẹ nhàng, không khí thoải mái. 5 sao!',
                    'created_at' => now()->subHours(6)
                ],
                [
                    'user_id' => $users[1]->id ?? $users[0]->id,
                    'content' => 'Cappuccino ở đây pha rất chuẩn, foam mịn màng. Chủ quán rất am hiểu về cà phê.',
                    'created_at' => now()->subHours(3)
                ]
            ];

            foreach ($feedbacks as $feedback) {
                Feedback::create($feedback);
            }
        }
    }
}
