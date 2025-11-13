<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class CheckSanctumTokenExpiration
{
    /**
     * If Authentication token is sent in with the request, check if the token is expired or not.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if ($token) {
            $accessToken = PersonalAccessToken::findToken($token);

            if($accessToken ){
                // Affect only to those token which has expiration set.
                if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
                    $accessToken->delete();
                    return response()->json(['message' => 'Token expired'], 401);
                }
            }
            else{
                return response()->json([
                    'message' => 'Invalid Token'
                ], 404);
            }
        }

        return $next($request);
    }
}
