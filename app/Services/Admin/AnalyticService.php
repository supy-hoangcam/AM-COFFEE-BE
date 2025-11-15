<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\PostStat;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnalyticService
{
    public function __construct()
    {
        //
    }

    public function getPostAnalytics()
    {
        $posts = Post::with([
            'stats' => function ($query) {
                $query->orderByDesc('updated_at')->limit(1);
            }
        ])
            ->paginate(10);

        $data = $posts->map(function ($post) {
            $latestStat = $post->stats->first();
            return [
                'post_id' => $post->id,
                'title' => $post->title,
                'content' => $post->content,
                'likes' => $latestStat ? $latestStat->likes : 0,
                'views' => $latestStat ? $latestStat->views : 0,
                'updated_at' => $latestStat ? $latestStat->updated_at : null,
            ];
        });
        return [
            'posts' => $posts,
            'data' => $data,
        ];
    }

    public function getWeeklyPostStats()
    {
        $start = now()->subDays(6)->startOfDay();
        $end = now()->endOfDay();

        // keep posts with stats in that range (same as before, for compatibility)
        $posts = Post::with([
            'stats' => function ($query) use ($start) {
                $query->where('updated_at', '>=', $start)
                    ->orderBy('updated_at', 'asc');
            }
        ])->get();

        // aggregate totals per day across all posts
        $rows = PostStat::selectRaw("DATE(updated_at) as date, SUM(likes) as likes_sum, SUM(views) as views_sum")
            ->whereBetween('updated_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->keyBy('date');

        // build 7-day range (dates as Y-m-d)
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $start->copy()->addDays($i)->toDateString();
        }

        $likes = [];
        $views = [];
        foreach ($dates as $date) {
            $row = $rows->get($date);
            $likes[] = [
                'date' => $date,
                'likes' => $row ? (int) $row->likes_sum : 0,
            ];
            $views[] = [
                'date' => $date,
                'views' => $row ? (int) $row->views_sum : 0,
            ];
        }

        return [
            'likes' => $likes,
            'views' => $views,
        ];
    }

    public function getAllProducts()
    {
        $products = Product::select('id', 'name', 'description', 'price', 'image_url', 'created_at', 'updated_at')->get()->toArray();
        if (!$products) {
            $products = [];
        }
        return $products;
    }

    public function addProduct(array $data, $image = null)
    {
        $product = new Product();
        $product->name = $data['name'];
        $product->description = $data['description'] ?? null;
        $product->price = $data['price'];
        if ($image) {
            // Store to storage/app/public/products; ensure storage:link is created
            $path = $image->store('products', 'public');
            // Public URL when storage:link exists -> public/storage/{path}
            $product->image_url = 'http://localhost:8000/storage/' . $path;
        } else {
            $product->image_url = $data['image_url'] ?? null;
        }
        $product->save();

        if (!$product) {
            throw new \Exception('Failed to add product');
        }
        return true;
    }

    public function deleteProduct(int $id): bool
    {
        $product = Product::withCount('posts')->findOrFail($id);

        // If product is linked to posts, abort here; caller must decide to delete posts first.
        if ($product->posts_count > 0) {
            throw new \RuntimeException('PRODUCT_HAS_POSTS:' . $product->posts()->pluck('id')->implode(','));
        }

        if (!empty($product->image_url)) {
            $imageUrl = (string) $product->image_url;

            if (Str::startsWith($imageUrl, ['http://', 'https://'])) {
                $baseHttp = 'http://localhost:8000';
                $baseHttps = 'https://localhost:8000';
                if (Str::startsWith($imageUrl, $baseHttp)) {
                    $path = substr($imageUrl, strlen($baseHttp));
                } elseif (Str::startsWith($imageUrl, $baseHttps)) {
                    $path = substr($imageUrl, strlen($baseHttps));
                } else {
                    $parts = parse_url($imageUrl);
                    $path = $parts['path'] ?? '';
                }
            } else {
                $path = $imageUrl;
            }

            $relative = null;
            if (Str::startsWith($path, '/storage/')) {
                $relative = ltrim(Str::after($path, '/storage/'), '/');
            } elseif (Str::startsWith($path, 'storage/')) {
                $relative = ltrim(Str::after($path, 'storage/'), '/');
            } elseif (Str::startsWith($path, 'products/')) {
                $relative = $path;
            }

            if (!empty($relative)) {
                try {
                    Storage::disk('public')->delete($relative);
                } catch (\Exception $e) {
                    \Log::error('Failed to delete product image: ' . $e->getMessage());
                }
            }
        }

        $product->delete();
        return true;
    }
}