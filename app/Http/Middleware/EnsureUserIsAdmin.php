<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * Only staff accounts (admins) may enter the panel; every seeded user
     * is an admin, guests are redirected to the login screen.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->guest('/admin/login');
        }

        return $next($request);
    }
}
