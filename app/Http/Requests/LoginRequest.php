<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Customer;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:customers,email',
            'password' => 'required|string',
        ];
    }

    /**
     * Handle the login logic.
     */
    public function handle(): array
    {
        $customer = Customer::where('email', $this->email)->first();

        if (!$customer || !Hash::check($this->password, $customer->password)) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials',
                ], 401)
            );
        }

        $token = $customer->createToken('auth_token')->plainTextToken;

        return [
            'customer' => $customer->load('profile'),
            'token' => $token,
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
