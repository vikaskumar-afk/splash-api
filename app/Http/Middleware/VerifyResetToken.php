<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class VerifyResetToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return response()->json(['message' => 'Invalid or expired reset token.'], 422);
        }

        // Ensure Step 2 (verify-otp) was completed
        if ($record->otp !== null) {
            return response()->json(['message' => 'OTP verification required.'], 422);
        }

        $expires = config('auth.passwords.users.expire', 60);
        if (Carbon::parse($record->created_at)->addMinutes($expires)->isPast()) {
            return response()->json(['message' => 'Reset token has expired.'], 422);
        }

        return $next($request);
    }
}
