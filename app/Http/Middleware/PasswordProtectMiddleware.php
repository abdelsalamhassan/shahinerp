<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasswordProtectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */public function handle($request, Closure $next)
    {
        // Check for a specific password in the request's query parameters
        if ($request->query('password') !== 'Zatca123!@#') {
            // Respond with unauthorized if the password does not match
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Allow the request to proceed if the password matches
        return $next($request);
    }
}
