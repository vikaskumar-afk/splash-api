<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Onboarding\OnboardingRequest;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\JsonResponse;

class OnboardingController extends Controller
{
    public function update(OnboardingRequest $request): JsonResponse
    {
        $step = $request->user()->profile->onboarding_step;

        $request->handle();

        $messages = [
            1 => 'Step 1: Role updated',
            2 => 'Step 2: Permissions updated',
            3 => 'Step 3: Profile completed. Onboarding finished!',
        ];

        return response()->json([
            'success' => true,
            'message' => $messages[$step] ?? 'Onboarding updated',
            'data' => new CustomerResource($request->user()->load('profile')),
        ]);
    }
}
