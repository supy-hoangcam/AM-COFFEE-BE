<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use App\Services\PostService;
use App\Services\FacebookService;
use App\Http\Requests\UpdatePostStatusRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\PostStat;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService,
        protected FacebookService $facebookService
    ) {
        $this->middleware('auth:manager');
    }

    public function index()
    {
        $manager = Auth::guard('manager')->user();
        if (!$manager) {
            return Common::errorResponse('Unauthorized', 401);
        }
        $posts = $this->postService->getManagerPosts((int)$manager->store_id);
        return Common::successResponse('Posts retrieved', ['posts' => $posts]);
    }

    public function show(int $id)
    {
        $manager = Auth::guard('manager')->user();
        if (!$manager) {
            return Common::errorResponse('Unauthorized', 401);
        }
        $detail = $this->postService->getPostDetail($id, (int)$manager->store_id);
        return Common::successResponse('Post detail retrieved', ['post' => $detail]);
    }

    public function updateStatusPost(UpdatePostStatusRequest $request)
    {
        try {
            $manager = Auth::guard('manager')->user();
            if (!$manager) {
                return Common::errorResponse('Unauthorized', 401);
            }

            $validated = $request->validated();
            $postId = $validated['id'];
            $status = $validated['status'];

            // Update post status
            $post = $this->postService->updatePostStatus($postId, $status, (int)$manager->store_id);

            $responseData = ['post_updated' => true];

            // If status is 'posted', post to Facebook
            if ($status === 'posted') {
                $imageUrl = $post->product->image_url ?? '';
                $caption = $post->title . "\n\n" . $post->content;

                if ($imageUrl) {
                    $fbResult = $this->facebookService->postPhotoToFacebook($imageUrl, $caption);
                    
                    if ($fbResult['success']) {
                        $responseData['facebook_posted'] = true;
                        $responseData['facebook_post_id'] = $fbResult['facebook_post_id'];
                        $responseData['facebook_url'] = "https://www.facebook.com/{$this->facebookService->getPageId()}/posts/{$fbResult['facebook_post_id']}";
                        
                        // Save Facebook post ID to database
                        $post->facebook_post_id = $fbResult['facebook_post_id'];
                        $post->save();
                    } else {
                        $responseData['facebook_posted'] = false;
                        $responseData['facebook_error'] = $fbResult['error'];
                        \Log::warning('Facebook post failed', [
                            'post_id' => $postId,
                            'error' => $fbResult['error']
                        ]);
                    }
                } else {
                    $responseData['facebook_posted'] = false;
                    $responseData['facebook_error'] = 'No product image available';
                }
            }

            return Common::successResponse('Post status updated successfully', $responseData);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to update post status: ' . $e->getMessage(), 500);
        }
    }

    public function updatePostStats(Request $request)
    {
        try {
            $manager = Auth::guard('manager')->user();
            if (!$manager) {
                return Common::errorResponse('Unauthorized', 401);
            }

            $validated = $request->validate([
                'post_id' => 'required|integer|exists:posts,id',
                'likes' => 'required|integer|min:0',
                'views' => 'required|integer|min:0',
            ]);

            // Verify post belongs to manager's store
            $post = $this->postService->getPostDetail((int)$validated['post_id'], (int)$manager->store_id);

            // Insert new stat record
            PostStat::create([
                'post_id' => $validated['post_id'],
                'likes' => $validated['likes'],
                'views' => $validated['views'],
                'updated_at' => now(),
            ]);

            return Common::successResponse('Post stats updated successfully', []);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to update post stats: ' . $e->getMessage(), 500);
        }
    }
}