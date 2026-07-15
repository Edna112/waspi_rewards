<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class VerifyAccessToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('access_token') ?? $request->bearerToken();

        if (! $token || ! PersonalAccessToken::findToken($token)) {
            // Returned directly (not abort()) so the response body is
            // always just `{}` (Laravel substitutes null with an empty
            // object) regardless of the request's Accept header — no
            // message, no stack trace, satisfying "should not return
            // anything" literally rather than relying on exception
            // rendering, which HTML-renders by default for non-JSON clients.
            return response()->json(null, 401);
        }

        return $next($request);
    }
}