<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // SECURITY CHECK: If the user is NOT an admin, show a 403 error
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403, 'Access Denied: Admins Only');
        }

        return $next($request);
    }
}
