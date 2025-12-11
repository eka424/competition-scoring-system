<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\EnsureEmailIsVerified as Middleware;

class EnsureEmailIsVerified extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, $next)
    {
        if (! $request->user() ||
            (! $request->user()->hasVerifiedEmail() &&
             ! $request->user()->isAdmin() && // Admins don't need email verification
             ! $request->user()->isPanitia() && // Panitia don't need email verification
             ! $request->user()->isJuri())) { // Juri don't need email verification
            return $request->expectsJson()
                    ? response()->json(['message' => 'Your email address is not verified.'], 409)
                    : redirect()->route('verification.notice');
        }

        return $next($request);
    }
}