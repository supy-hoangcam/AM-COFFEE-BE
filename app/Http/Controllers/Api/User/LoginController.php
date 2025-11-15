<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request) {
        try {
            $credentials = $request->validated();
            
            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return Common::errorResponse('Unauthorized', 'Invalid credentials', 401);
            }

            $token = $user->createToken('admin_token')->plainTextToken;

            return Common::successResponse('Login successful', [
                'user' => $user,
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return Common::errorResponse('Login failed', ['error' => $e->getMessage()], 500);
        }
    }

    public function register(UserRegisterRequest   $request) {
        try {
            $credentials = $request->validated();
            $user = new User($credentials);
            $user->save();

            return Common::successResponse('Registration successful', [
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return Common::errorResponse('Registration failed', ['error' => $e->getMessage()], 500);
        }

    }
}