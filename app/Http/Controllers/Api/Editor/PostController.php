<?php

namespace App\Http\Controllers\Api\Editor;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use App\Http\Requests\AddPostRequest;
use App\Models\Post;
use App\Models\Editor;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:editor');
    }
    public function getAllMyPosts()
    {
        try {
            $editor = Auth::guard('editor')->user();
            
            if (!$editor) {
                return Common::errorResponse('Unauthorized', 401);
            }

            // Get all posts where store_id = editor's store_id and author_id = editor's name
            $posts = Post::where('store_id', $editor->store_id)
                ->where('author_id', $editor->name)
                ->with(['product', 'store'])
                ->orderBy('created_at', 'desc')
                ->get();

            return Common::successResponse('Get all my posts successfully', $posts->toArray());
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to get posts: ' . $e->getMessage(), 500);
        }
    }

    public function addPost(AddPostRequest $request)
    {
        try {
            $editor = Auth::guard('editor')->user();

            if (!$editor) {
                return Common::errorResponse('Unauthorized', 401);
            }

            $validated = $request->validated();

            $post = Post::create([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'product_id' => $validated['product_id'],
                'author_id' => $editor->name,
                'store_id' => $editor->store_id,
                'status' => 'pending',
            ]);

            return Common::successResponse('Post created successfully', $post->toArray());
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to create post: ' . $e->getMessage(), 500);
        }
    }
}
