<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use Illuminate\Http\Request;
use App\Http\Requests\AddProductRequest;
use App\Http\Requests\DeleteProductRequest;
use App\Services\Admin\AnalyticService;

class AnalyticController extends Controller
{
    public function __construct(
        protected AnalyticService $analyticService
    )
    {
        $this->middleware('auth:admin');
    }
    public function getPostAnalytics(Request $request)
    {
        $result = $this->analyticService->getPostAnalytics();
        $posts = $result['posts'];
        $data = $result['data'];
        return Common::successResponse('Post analytics retrieved successfully', [
            'data' => $data,
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ]);
    }

    public function getWeeklyPostStats(Request $request)
    {
        $result = $this->analyticService->getWeeklyPostStats();
        $likes = $result['likes'];
        $views = $result['views'];
        return Common::successResponse('Weekly post stats retrieved successfully', [
            'likes' => $likes,
            'views' => $views,
        ]);
    }

    public function getAllProducts(Request $request)
    {
        try {
            $products = $this->analyticService->getAllProducts();
            return Common::successResponse('Product analytics retrieved successfully', $products);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to retrieve product analytics', 500);
        }
    }

    public function addProduct(AddProductRequest $request)
    {
        try {
            $data = $request->validated();
            $image = $request->file('image');
            $result = $this->analyticService->addProduct($data, $image);
            if (!$result) {
                return Common::errorResponse('Failed to add product', 500);
            }
            return Common::successResponse('Product added successfully', []);
        } catch (\Exception $e) {
            return Common::errorResponse('Failed to add product', 500);
        }
    }

    public function deleteProduct(DeleteProductRequest $request)
    {
        try {
            $id = (int) $request->validated()['id'];
            $this->analyticService->deleteProduct($id);
            return Common::successResponse('Xoá sản phẩm thành công', []);
        } catch (\Exception $e) {
            if ($e instanceof \RuntimeException && str_starts_with($e->getMessage(), 'PRODUCT_HAS_POSTS:')) {
                return Common::errorResponse('Không thể xoá sản phẩm vì đang có bài viết liên kết.', ['code' => 'PRODUCT_HAS_POSTS'], 409);
            }
            return Common::errorResponse('Xoá sản phẩm thất bại', ['exception' => $e->getMessage()], 500);
        }
    }
}