<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\SaveUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Services\V1\OtpService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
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

#[Group('Auth')]
class RegisteredUserController extends Controller
{
    /**
     * Register a new user.
     *
     * @unauthenticated
     */
    public function __invoke(SaveUserRequest $request, OtpService $otpService): JsonResponse|UserResource
    {
        $userData = $request->validated();
        try {

            $user = new User;
            $user->email = $userData['email'];
            $user->name = $userData['name'];
            $user->password = Hash::make($userData['password']);
            try {
                /**
                 * User registration is a two-step process:
                 * 1. Create the user record in the database.
                 * 2. Send an OTP to the user's email address.
                 *
                 * If either step fails, we roll back the transaction.
                 */
                DB::beginTransaction();
                if (! $user->save()) {
                    return response()->json([
                        'message' => 'Unable to register the user.',
                    ], 500);
                }

                // Refresh the user instance to ensure all attributes are up to date.
                // Otherwise, is_verified stays null in response.
                $user->refresh();

                $otpService->sendOtp($user);

                DB::commit();

                /**
                 * Return the newly created user resource.
                 * An OTP is also sent to the user's email address.
                 */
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
