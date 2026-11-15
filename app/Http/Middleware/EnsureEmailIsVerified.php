<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The office's data opens only after the user has confirmed their e-mail
 * address. The web shows the verification page, the API answers 403.
 */
class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (config('rokovnik.require_email_verification') && $user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => __('verification.required'), 'code' => 'email_unverified'], 403);
            }

            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
