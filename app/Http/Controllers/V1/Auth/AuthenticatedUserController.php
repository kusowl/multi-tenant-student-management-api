<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginUserRequest;
use App\Http\Resources\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedUserController extends Controller
{
    public function store(LoginUserRequest $request)
    {
        $credentials = $request->validated();
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (! (bool) $user->is_verified) {
                return response()->json([
                    'message' => 'Please verify your email address.',
                ], 403);
            }

            $user->tokens()->delete();

            // Not specifying abilities for now
            $token = $user->createToken('api-token', ['*'], now()->addHours(24))->plainTextToken;

            return response()->json([
                'user' => new UserResource($user),
                'token' => $token,
                'tokenType' => 'Bearer',
            ], 200);
        }

        return response()->json([
            'message' => 'Credentials do not match.',
        ], 404);

    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    public function show()
    {
        return new UserResource(Auth::user());
    }
}
