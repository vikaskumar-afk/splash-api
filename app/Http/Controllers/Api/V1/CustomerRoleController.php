<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomerRole;
use App\Http\Resources\CustomerRoleResource;
use Illuminate\Http\JsonResponse;

class CustomerRoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = CustomerRole::where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => CustomerRoleResource::collection($roles),
        ]);
    }
}
