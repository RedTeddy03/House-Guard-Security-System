<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/');
        }

        $user = auth()->user();
        
        // Check if user has the required role
        if (!$user || strtolower($user->role) !== strtolower($role)) {
            abort(403, 'Unauthorized access. ' . ucfirst($role) . ' role required.');
        }

        return $next($request);
    }
}
