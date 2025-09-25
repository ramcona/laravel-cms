<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\RouteManagement;

class RoutePermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guest()) {
            return redirect('/admin/login');
        }

        $routeName = $request->route() ? $request->route()->getName() : null;

        if ($routeName) {
            $routeManagement = RouteManagement::where('route_name', $routeName)->first();

            if ($routeManagement && $routeManagement->is_active) {
                // Assuming permissions are stored in a many-to-many relationship with roles
                // and roles are assigned to RouteManagement entries.
                // For now, we'll just check if the user has any permission associated with the route.
                // This will be refined when implementing RouteManagement permissions.
                if (Auth::user()->hasAnyPermission(explode(',', $routeManagement->middleware))) { // Placeholder for actual permission check
                    return $next($request);
                }
            } else if (!$routeManagement) {
                // If route is not in RouteManagement, allow access for now.
                // This can be changed to deny by default if desired.
                return $next($request);
            }
        }

        // If no specific route permission is found or route is inactive, check for general admin access
        if (Auth::check() && (Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin'))) {
            return $next($request);
        }

        abort(403, 'Unauthorized action for this route.');
    }
}
