<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Api\Manager\LoginController as ManagerLoginController;
use App\Http\Controllers\Api\Editor\LoginController as EditorLoginController;
use App\Http\Controllers\Api\Editor\PostController as EditorPostController;
use App\Http\Controllers\Api\User\LoginController as UserLoginController;
use App\Http\Controllers\Api\Admin\AnalyticController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Manager\PostController as ManagerPostController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProductController;

Route::group([
    'prefix' => 'admin',
    'middleware' => 'auth:admin'
], function () {
    Route::get('/analytics/posts', [AnalyticController::class, 'getPostAnalytics']);
    Route::get('/analytics/weekly-stats', [AnalyticController::class, 'getWeeklyPostStats']);
    Route::get('/employees/get-all-employees', [AdminUserController::class, 'getAllEmployees']);
    Route::post('/employees/add-employee', [AdminUserController::class, 'addEmployee']);
    Route::post('/employees/delete-employees', [AdminUserController::class, 'deleteEmployees']);
    Route::post('/employees/update-role-employees', [AdminUserController::class, 'updateRoleEmployees']);
    Route::get('/products/get-all-products', [AnalyticController::class, 'getAllProducts']);
    Route::post('/products/add-product', [AnalyticController::class, 'addProduct']);
    Route::post('/products/delete-product', [AnalyticController::class, 'deleteProduct']);
});


Route::group([
    'prefix' => 'manager',
    'middleware' => 'auth:manager'
], function () {
    Route::get('/posts', [ManagerPostController::class, 'index']);
    Route::get('/posts/{id}', [ManagerPostController::class, 'show']);
    Route::post('/posts/update-status-post', [ManagerPostController::class, 'updateStatusPost']);
    Route::post('/posts/update-post-stats', [ManagerPostController::class, 'updatePostStats']);
});

Route::group([
    'prefix' => 'editor',
    'middleware' => 'auth:editor'
], function () {
    Route::get('/posts/get-all-my-posts', [EditorPostController::class, 'getAllMyPosts']);
    Route::post('/posts/add-post', [EditorPostController::class, 'addPost']);
});

Route::post('/admin/login', [AdminLoginController::class, 'login']);
Route::post('/manager/login', [ManagerLoginController::class, 'login']);
Route::post('/editor/login', [EditorLoginController::class, 'login']);
Route::post('/login', [UserLoginController::class, 'login']);
Route::post('/register', [UserLoginController::class, 'register']);

// Feedback routes
Route::get('/feedbacks', [FeedbackController::class, 'index']);
Route::middleware('auth:user')->post('/feedbacks', [FeedbackController::class, 'store']);

// Public Posts routes
Route::get('/posts', [PostController::class, 'getApprovedPosts']);
Route::get('/posts/{id}', [PostController::class, 'getPostDetail']);

// Public Products route (for homepage)
Route::get('/products', [ProductController::class, 'index']);