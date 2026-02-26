<?php

namespace App\Http\Requests\Api\V1\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $step = $this->user()->profile->onboarding_step;

        return match ($step) {
            1 => ['customer_role_id' => 'required|exists:customer_roles,id'],
            2 => [
                'notification' => 'required|boolean',
                'data_access' => 'required|boolean',
            ],
            3 => [
                'full_name' => 'required|string|max:255',
                'age' => 'required|integer|min:1|max:120',
                'addressed_to' => 'required|string|max:50',
                'pronouned_as' => 'nullable|string|max:50',
                'contact_number' => 'nullable|numeric|digits:10',
                'contact_email' => 'nullable|email|max:255',
            ],
            default => [],
        };
    }

    public function handle(): void
    {
        $step = $this->user()->profile->onboarding_step;

        match ($step) {
            1 => $this->user()->profile()->update([
                'customer_role_id' => $this->customer_role_id,
                'onboarding_step' => 2,
            ]),
            2 => $this->user()->profile()->update([
                'notification' => $this->notification,
                'data_access' => $this->data_access,
                'onboarding_step' => 3,
            ]),
            3 => $this->user()->profile()->update([
                'full_name' => $this->full_name,
                'age' => $this->age,
                'addressed_to' => $this->addressed_to,
                'pronouned_as' => $this->pronouned_as,
                'contact_number' => $this->contact_number,
                'contact_email' => $this->contact_email,
                'is_onboarding_completed' => true,
            ]),
            default => null,
        };
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation errors for Step ' . $this->user()->profile->onboarding_step,
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
