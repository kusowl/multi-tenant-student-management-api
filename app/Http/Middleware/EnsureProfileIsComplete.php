<?php

namespace App\Http\Middleware;

use App\Enums\Roles;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnsureProfileIsComplete
{
    /**
     * Ensure profile is completed
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, Roles $role): Response
    {
        $isCompleted = match ($role) {
            Roles::Institute => $request->user()->instituteProfile()->exists(),
            Roles::Student => $request->user()->studentProfile()->exists(),
            Roles::Teacher => $request->user()->teacherProfile()->exists(),
            default => throw new NotFoundHttpException,
        };

        if ($isCompleted !== true) {
            return $next($request);
        } else {
            return response()->json([
                'message' => 'Complete the profile.',
            ], 400);
        }
    }
}
