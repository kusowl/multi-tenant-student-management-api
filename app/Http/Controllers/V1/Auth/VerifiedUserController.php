<?php

namespace app\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\VerifyEmailRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifiedUserController extends Controller
{
    public function show(VerifyEmailRequest $request): JsonResponse
    {
        $request = $request->validated();
        $user = User::find($request['id']);

        if (! $user) {
            return response()->json(['message' => 'Invalid verification link.'], 404);
        }

        if (! hash_equals(sha1($user->getEmailForVerification()), $request['hash'])) {
            return response()->json(['message' => 'Invalid or tampered signature.'], 403);
        }

        if (now()->timestamp > $request['expires']) {
            return response()->json(['message' => 'Link expired.'], 403);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email already verified.'], 202);
        }

        // Update laravel's internal 'email_verified_at' column, along with
        // Our inter verification check column
        DB::transaction(function () use ($user) {
            $user->markEmailAsVerified();
            $user->is_verified = true;
            $user->save();
        });
        event(new Verified($user->refresh()));

        return response()->json(['message' => 'Email verified successfully.']);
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

        $user->sendEmailVerificationNotification();
        event(new Registered($user));

        return response()->json(['message' => 'If your account exists, we have sent a verification link.']);
    }
}
