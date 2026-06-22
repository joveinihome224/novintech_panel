<?php

namespace NovinTech\AdminBuilder\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class RedirectIfAdminAuthenticated
 *
 * Middleware to redirect already authenticated admin users away from guest-only
 * pages (such as the login page) to the main administration dashboard.
 *
 * @package NovinTech\AdminBuilder\Http\Middleware
 */
class RedirectIfAdminAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * Checks if the admin user is already logged in using the configured guard.
     * If authenticated, they are redirected to the admin home/index page.
     * Otherwise, the request proceeds to the next handler.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$guards
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // 1. Retrieve the configured admin guard from the package configuration
        $guard = config('adminbuilder.guard', 'admin');

        // 2. Redirect to the admin dashboard if the user is already authenticated
        if (Auth::guard($guard)->check()) {
            return redirect()->route('admin.index');
        }

        // 3. Proceed with the request if the user is not authenticated (guest)
        return $next($request);
    }
}
