<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    /**
     * Lấy danh sách tất cả bài posts đã được duyệt (công khai)
     */
    public function getApprovedPosts(): JsonResponse
    {
        try {
            $posts = Post::where('status', 'posted')
                ->with(['store:id,name', 'product:id,name,price,image_url'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $posts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách bài viết'
            ], 500);
        }
    }

    /**
     * Lấy chi tiết một bài post
     */
    public function getPostDetail($id): JsonResponse
    {
        try {
            $post = Post::where('status', 'posted')
                ->with(['store:id,name', 'product:id,name,price,image_url,description'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $post
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bài viết không tồn tại'
            ], 404);
        }
    }
}
