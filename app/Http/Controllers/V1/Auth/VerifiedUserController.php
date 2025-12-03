<?php

namespace App\Http\Controllers\V1\Auth;

use App\Exceptions\V1\Otp\OtpExpiredException;
use App\Exceptions\V1\Otp\OtpInvalidException;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\VerifyEmailRequest;
use App\Http\Requests\V1\Auth\VerifyOtpRequest;
use App\Models\User;
use App\Services\V1\OtpService;
use Dedoc\Scramble\Attributes\ExcludeRouteFromDocs;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

#[Group('Auth')]
class VerifiedUserController extends Controller
{
    public function __construct(private readonly OtpService $otpService) {}

    /**
     * Verify Email using OTP
     *
     * @unauthenticated
     *
     * @param  VerifyOtpRequest  $request  The request instance containing the email and OTP.
     */
    public function verifyOtp(VerifyOtpRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();
            $otp = $request->otp;

            if (! $user) {
                throw new OtpInvalidException;
            }

            $this->otpService->verifyOtp($user, $otp);
            try {
                DB::beginTransaction();
                $user->email_verified_at = now();
                $user->is_verified = true;
                $user->save();
                DB::commit();

                return response()->json([
                    'message' => 'Email verified successfully.',
                ]);

            } catch (\Throwable $e) {
                DB::rollBack();

                return response()->json([
                    'message' => 'Something went wrong.',
                ], 500);
            }
        } catch (OtpExpiredException $e) {
            return response()->json([
                'message' => 'Given OTP has expired.',
            ], 400);
        } catch (OtpInvalidException $e) {
            return response()->json([
                'message' => 'Given OTP is invalid.',
            ], 400);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong. Try again',
            ], 500);
        }
    }

    /**
     * Resend OTP to the user email.
     *
     * @unauthenticated
     *
     * @param  Request  $request  The HTTP request instance containing the email address.
     */
    public function resendOtp(Request $request)
    {
        $validated = $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $validated['email'])->first();
        if (! $user) {
            return response()->json(['message' => 'OTP sent if account exists']);
        }

        if ($user->is_verified) {
            return response()->json(['message' => 'Email already verified'], 400);
        }
        try {
            $this->otpService->sendOtp($user);

            return response()->json(['message' => 'OTP sent if account exists']);

        } catch (\Throwable $e) {
            return response()->json(['message' => 'Something went wrong. Try again'], 500);
        }

    }

    // Hide this from documentation.
    #[ExcludeRouteFromDocs]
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

    // Hide this from documentation.
    #[ExcludeRouteFromDocs]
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
