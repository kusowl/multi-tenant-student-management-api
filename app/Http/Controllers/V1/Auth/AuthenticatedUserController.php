<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginUserRequest;
use App\Http\Resources\V1\UserResource;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Group('Auth')]
class AuthenticatedUserController extends Controller
{
    /**
     * Log in a user.
     *
     * @unauthenticated
     */
    public function store(LoginUserRequest $request)
    {
        try {
            $credentials = $request->validated();

            // We will check if the credentials are matched and user had been verified their email.
            // Then will destroy previous tokens and return a new token.

            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                if (! isset($user->is_verified) || ! (bool) $user->is_verified) {
                    return response()->json([
                        'message' => 'Please verify your email address.',
                    ], 403);
                }
                // Delete all previous tokens and generate a new one
                DB::beginTransaction();
                $user->tokens()->delete();
                // Not specifying abilities for now
                $token = $user->createToken('api-token', ['*'], now()->addHours(24))->plainTextToken;
                DB::commit();

                return response()->json([
                    'user' => new UserResource($user),
                    'token' => $token,
                    'tokenType' => 'Bearer',
                ]);
            }

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }

        return response()->json([
            'message' => 'Incorrect username or password.',
        ], 401);

    }

    /**
     * Log out a user.
     */
    public function destroy(Request $request)
    {
        // Delete the current access token of the logged-in user.
        try {
            $token = $request->user()->currentAccessToken();

            if (! $token) {
                return response()->json([
                    'message' => 'No active token found.',
                ], 400);
            }

            $token->delete();

            return response()->json([
                'message' => 'Successfully logged out',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong when logging out.',
            ], 500);
        }
    }

    /**
     * Get details of currently logged-in user
     */
    public function show()
    {
        return response()->json([
            'user' => new UserResource(Auth::user()),
        ], 200);
    }
}
