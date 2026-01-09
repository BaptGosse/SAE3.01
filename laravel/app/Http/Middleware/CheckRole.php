<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware for role-based access control.
 *
 * This middleware verifies that the authenticated user has the required role
 * before allowing access to protected routes. If the user doesn't have the
 * necessary role, they receive a 403 Forbidden error.
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user has the specified role. If not authenticated
     * or lacks the required role, access is denied.
     *
     * @param  Request  $request  The incoming HTTP request
     * @param  Closure  $next  The next middleware in the pipeline
     * @param  string  $role  The required role name (e.g., "Admin", "Club Manager")
     * @return Response The HTTP response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if the user is authenticated (redundant security check)
        if (! $request->user()) {
            return redirect()->route('home');
        }

        // Check if the user has the required role using the hasRole() method
        // If the user doesn't have the required role, deny access
        if (! $request->user()->hasRole($role)) {
            // Return a 403 (Forbidden) error
            abort(403, 'Vous n\'avez pas les droits pour accéder à cette page.');
        }

        return $next($request);
    }
}
