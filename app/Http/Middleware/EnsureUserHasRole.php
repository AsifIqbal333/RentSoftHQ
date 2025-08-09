<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $roleMethod = match ($role) {
            'admin' => 'isAdmin',
            'owner' => 'isOwner',
            'manager' => 'isManager',
            'user' => 'isUser',
            'tenant' => 'isTenant',
        };

        if (!$request->user()->{$roleMethod}()) {
            return back();
        }

        return $next($request);
    }
}
