<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\SaveUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Notifications\SendOtpNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/*
 * This controller is invokable because it has a single responsibility: handling user registration.
 *
 * Any additional actions—such as restricting unverified users, managing verification statistics,
 * or handling verification-related logic—should be implemented in their own dedicated controllers.
 *
 * Keeping this controller focused ensures a clean separation of concerns and maintainable code.
 */
class RegisteredUserController extends Controller
{
    /**
     * Handle the incoming registration request.
     */
    public function __invoke(SaveUserRequest $request): JsonResponse|UserResource
    {
        $userData = $request->validated();
        try {

            $user = new User;
            $user->email = $userData['email'];
            $user->name = $userData['name'];
            $user->password = Hash::make($userData['password']);
            try {
                DB::beginTransaction();
                if (! $user->save()) {
                    return response()->json([
                        'message' => 'Unable to register the user.',
                    ], 500);
                }

                // Refresh the user instance to ensure all attributes are up to date.
                // Otherwise, is_verified stays null in response.
                $user->refresh();

                // Generate OTP
                $otp = rand(100000, 999999);
                Cache::put('otp_'.$user->id, $otp, now()->addMinutes((int) config('app.otp_lifespan')));

                // Notify otp in mail
                $user->notify(new SendOtpNotification($otp));

                DB::commit();

                return response()->json([
                    'user' => new UserResource($user),
                ], 201);
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error($e->getMessage());
                Log::error($e->getTraceAsString());

                return response()->json([
                    'message' => 'Unable to register the user.',
                ], 500);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
