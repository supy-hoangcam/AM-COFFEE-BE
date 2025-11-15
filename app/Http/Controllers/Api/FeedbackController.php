<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    /**
     * Lấy danh sách feedbacks với phân trang
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 5);
            
            $feedbacks = Feedback::with('user:id,name')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $feedbacks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách feedback'
            ], 500);
        }
    }

    /**
     * Tạo feedback mới (cần đăng nhập)
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'content' => 'required|string|min:1|max:1000'
            ], [
                'content.required' => 'Nội dung feedback không được để trống',
                'content.min' => 'Nội dung feedback phải có ít nhất 1 ký tự',
                'content.max' => 'Nội dung feedback không được vượt quá 1000 ký tự'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $feedback = Feedback::create([
                'user_id' => Auth::id(),
                'content' => $request->input('content')
            ]);

            $feedback->load('user:id,name');

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã gửi feedback!',
                'data' => $feedback
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi feedback'
            ], 500);
        }
    }
}
