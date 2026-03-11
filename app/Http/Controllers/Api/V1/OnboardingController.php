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
        $user = $request->user();
        $profile = $user->profile;

        // If onboarding is already completed
        if ($profile->is_onboarding_completed) {
            return response()->json([
                'success' => true,
                'message' => 'Onboarding is already completed.',
                'data' => new CustomerResource($user->load('profile')),
            ]);
        }
        // If onboarding step is already completed
        $requestedStep = $request->getRequestedStep();
        if ($requestedStep && $requestedStep < $profile->onboarding_step) {
            return response()->json([
                'success' => true,
                'message' => "Step $requestedStep is already completed.",
                'data' => new CustomerResource($user->load('profile')),
            ]);
        }

        $step = $profile->onboarding_step;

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
