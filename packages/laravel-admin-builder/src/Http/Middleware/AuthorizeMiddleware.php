<?php

namespace NovinTech\AdminBuilder\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class Authorize
 *
 * Middleware to enforce route-based authorization.
 * It checks if the authenticated user has the necessary permission
 * corresponding to the current route's name.
 *
 * @package NovinTech\AdminBuilder\Http\Middleware
 */
class AuthorizeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): Response $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // check authorization
        if (!Auth::guard(config("adminbuilder.guard"))->check()) {
            return redirect()->route(config("adminbuilder.redirects.login"));
        }


        // check permissions
        $route = $request->route();

        // Skip authorization if no route is defined
        if (! $route) {
            return $next($request);
        }

        $routeName = $route->getName();

        // Skip authorization if the route has no name defined
        if (! $routeName) {
            return $next($request);
        }

        $user = Auth::guard(config("adminbuilder.guard"))->user();
        // Abort with 403 Forbidden if the user is authenticated
        // but lacks the specific permission for this route
        if ($user && ! $user->can($routeName) && !$user->hasRole("super_admin")) {
            abort(403, 'You do not have the required permission to access this section.');
        }

        return $next($request);
    }
}
