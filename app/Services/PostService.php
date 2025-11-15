<?php

namespace App\Services;

use App\Models\Post;

class PostService
{
    public function getManagerPosts(int $storeId)
    {
        return Post::with(['product:id,name', 'store:id,name'])
            ->where('store_id', $storeId)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($p) {
                // Get latest stat
                $latestStat = $p->stats()->orderByDesc('updated_at')->first();
                
                return [
                    'id' => $p->id,
                    'title' => $p->title,
                    'author' => $p->author_id,
                    'status' => $p->status,
                    'created_at' => $p->created_at,
                    'updated_at' => $p->updated_at,
                    'product_name' => $p->product?->name,
                    'store_name' => $p->store?->name,
                    'facebook_post_id' => $p->facebook_post_id,
                    'facebook_url' => $p->facebook_post_id ? "https://www.facebook.com/" . env('FACEBOOK_PAGE_ID') . "/posts/" . $p->facebook_post_id : null,
                    'likes' => $latestStat?->likes ?? 0,
                    'views' => $latestStat?->views ?? 0,
                ];
            });
    }

    public function getPostDetail(int $postId, int $storeId)
    {
        $post = Post::with(['product', 'store'])
            ->where('store_id', $storeId)
            ->where('id', $postId)
            ->firstOrFail();

        return [
            'id' => $post->id,
            'title' => $post->title,
            'content' => $post->content,
            'author' => $post->author_id,
            'status' => $post->status,
            'created_at' => $post->created_at,
            'updated_at' => $post->updated_at,
            'store' => [
                'id' => $post->store?->id,
                'name' => $post->store?->name,
            ],
            'product' => $post->product ? [
                'id' => $post->product->id,
                'name' => $post->product->name,
                'description' => $post->product->description,
                'price' => $post->product->price,
                'image_url' => $post->product->image_url,
            ] : null,
        ];
    }

    public function updatePostStatus(int $postId, string $status, int $storeId)
    {
        $post = Post::with(['product'])
            ->where('store_id', $storeId)
            ->where('id', $postId)
            ->firstOrFail();

        $post->status = $status;
        $post->save();

        return $post;
    }
}