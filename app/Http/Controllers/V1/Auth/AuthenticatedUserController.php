<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginUserRequest;
use App\Http\Resources\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthenticatedUserController extends Controller
{
    public function store(LoginUserRequest $request)
    {
        try {
            // This make sures that request has all the necessary parameters.
            // If not an error with 422 code is returned.
            $credentials = $request->validated();

            // We will check if the credentials are matched and user had been verified their email.
            // If, so previous token is deleted and new token with user resource is returned.

            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                if (! isset($user->is_verified) && ! (bool) $user->is_verified) {
                    return response()->json([
                        'message' => 'Please verify your email address.',
                    ], 403);
                }

                try {
                    DB::beginTransaction();

                    $user->tokens()->delete();
                    // Not specifying abilities for now
                    $token = $user->createToken('api-token', ['*'], now()->addHours(24))->plainTextToken;

                    DB::commit();

                    return response()->json([
                        'user' => new UserResource($user),
                        'token' => $token,
                        'tokenType' => 'Bearer',
                    ], 200);

                } catch (\Throwable $e) {
                    DB::rollBack();

                    return response()->json([
                        'message' => 'Something went wrong.',
                    ], 500);
                }
            }

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }

        return response()->json([
            'message' => 'Credentials do not match.',
        ], 401);

    }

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

    public function show()
    {
        return response()->json([
            'user' => new UserResource(Auth::user()),
        ], 200);
    }
}
