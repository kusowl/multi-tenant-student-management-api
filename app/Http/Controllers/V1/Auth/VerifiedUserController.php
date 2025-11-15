<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\VerifyEmailRequest;
use App\Http\Requests\V1\Auth\VerifyOtpRequest;
use App\Models\User;
use App\Notifications\SendOtpNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VerifiedUserController extends Controller
{
    public function verifyOtp(VerifyOtpRequest $request)
    {
        try {
            $cachedOtp = Cache::get('otp_'.$request->id);

            if (! $cachedOtp) {
                return response()->json(['message' => 'OTP expired'], 410);
            }

            if ($cachedOtp != $request->otp) {
                return response()->json(['message' => 'Invalid OTP'], 422);
            }

            // OTP is correct then verify user
            $user = User::findOrFail($request->id);

            DB::transaction(function () use ($user) {
                $user->email_verified_at = now();
                $user->is_verified = true;
                $user->save();
            });

            Cache::forget('otp_'.$request->user_id);

            return response()->json(['message' => 'User verified successfully'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User does not exist.',
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong. Try again',
            ], 500);
        }
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json(['message' => 'OTP sent if account exists'], 200);
        }

        // Remove old OTP if exist
        Cache::forget('otp_'.$user->id);

        if ($user->is_verified) {
            return response()->json(['message' => 'Email already verified'], 400);
        }

        $otp = rand(100000, 999999);

        Cache::put(
            'otp_'.$user->id,
            $otp,
            now()->addMinutes(
                (int) config('app.otp_lifespan')
            )
        );

        $user->notify(new SendOtpNotification($otp));

        return response()->json(['message' => 'OTP sent if account exists'], 200);
    }

    public function show(VerifyEmailRequest $request): JsonResponse
    {
        // This make sures that request has all the necessary parameters and link is valid.
        // If not an error with 422 code is returned.

        $data = $request->validated();
        try {

            $user = User::findOrFail($data['id']);

            if (! hash_equals(sha1($user->getEmailForVerification()), $data['hash'])) {
                return response()->json(['message' => 'Invalid or tampered signature.'], 403);
            }

            if (now()->timestamp > $data['expires']) {
                return response()->json(['message' => 'Link expired.'], 410);
            }

            if ($user->hasVerifiedEmail()) {
                return response()->json(['message' => 'Email already verified.'], 208);
            }

            // Update laravel's internal 'email_verified_at' column, along with
            // Our inter verification check column
            DB::transaction(function () use ($user) {
                $user->markEmailAsVerified();
                $user->is_verified = true;
                $user->save();
            });

            event(new Verified($user->refresh()));

            return response()->json(['message' => 'Email verified successfully.'], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            // In any circumstances if user is not found even after validation rules.
            return response()->json([
                'message' => 'User not found with this id.',
            ], 404);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong while verifying email.',
            ], 500);

        }

    }

    public function resendEmail(Request $request): JsonResponse
    {

        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json(['message' => 'If your account exists, we have sent a verification link.']);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email already verified.'], 400);
        }

        try {
            $user->sendEmailVerificationNotification();
            event(new Registered($user));
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Unable to send verification email at this time.'], 500);
        }

        return response()->json(['message' => 'If your account exists, we have sent a verification link.']);
    }
}
