<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\SaveUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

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

        $user = new User;
        $user->email = $userData['email'];
        $user->name = $userData['name'];
        $user->password = Hash::make($userData['password']);

        if ($user->save()) {
            /*
             * Refresh the user instance to ensure all attributes are up to date.
             * Otherwise, is_verified stays null in response.
             */
            $user->refresh();

            // Send the email verification link
            event(new Registered($user));

            return new UserResource($user);
        }

        return response()->json([
            'error' => 'Unable to register the user.',
        ], 500);
    }
}
