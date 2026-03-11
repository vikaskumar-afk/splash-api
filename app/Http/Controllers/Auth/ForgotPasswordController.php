<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /**
     * Step 1: Send OTP to User
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = Customer::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email does not exist.'
            ], 404);
        }

        $otp = rand(10000, 99999);    // OTP is a 5-digit number
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'otp' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        $user->notify(new OtpNotification($otp));

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to your email.',
            'email' => $request->email,
            'token' => $token,
        ], 200);
    }

    /**
     * Step 2: Verify OTP and return Reset Token
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
            'token' => 'required|string',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->otp, $record->otp) || !Hash::check($request->token, $record->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP or token.'
            ], 422);
        }

        // Check if OTP is expired (e.g., 60 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired.'
            ], 422);
        }

        // Maintain the same token but clear OTP and refresh expiry
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->update([
                'otp' => null, // OTP is single-use
                'created_at' => now(), // Refresh expiry for the token
            ]);

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully.',
            'data' => [
                'email' => $request->email,
            ],
            'token' => $request->token,
        ], 200);
    }

    /**
     * Step 3: Reset Password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $user = Customer::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Delete reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully.',
            'data' => [
                'email' => $request->email,
            ],
        ], 200);
    }
}
