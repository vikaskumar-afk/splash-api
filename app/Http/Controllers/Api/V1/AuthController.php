<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CustomerResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->handle();

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => new CustomerResource($data['customer']),
            'token' => $data['token']
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->handle();

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => new CustomerResource($data['customer']),
            'token' => $data['token']
        ], 201);
    }
}
