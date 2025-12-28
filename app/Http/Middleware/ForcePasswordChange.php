<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Allowlist routes to avoid redirect loop
            $allowed = [
                'password.change.form',
                'password.change.update',
                'logout',
            ];

            if (($user->must_change_password ?? false) === true) {
                if (!in_array(optional($request->route())->getName(), $allowed, true)) {
                    return redirect()->route('password.change.form');
                }
            }
        }

        return $next($request);
    }
}
