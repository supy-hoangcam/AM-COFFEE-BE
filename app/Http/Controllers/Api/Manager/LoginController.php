<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Helpers\Common;
use App\Models\Manager;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request) {
        try {
            $credentials = $request->validated();
            
            $user = Manager::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return Common::errorResponse('Unauthorized', 'Invalid credentials', 401);
            }

            $token = $user->createToken('manager_token')->plainTextToken;

            return Common::successResponse('Login successful', [
                'user' => $user,
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return Common::errorResponse('Login failed', ['error' => $e->getMessage()], 500);
        }
    }
}