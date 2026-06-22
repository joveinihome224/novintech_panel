<?php

/**
 * Admin Panel Authentication and Authorization Configuration.
 *
 * This file defines the authentication guard, redirection routes,
 * and authorization middleware used specifically for the admin panel.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Admin Authentication Guard
    |--------------------------------------------------------------------------
    |
    | Defines the guard that will be used to authenticate administrative users.
    | This guard must be defined in your application's `config/auth.php` file.
    | Supported options typically include 'web', 'api', or custom admin guards.
    |
    */
    'guard' => 'web',

    /*
    |--------------------------------------------------------------------------
    | Redirection Destinations
    |--------------------------------------------------------------------------
    |
    | Specifies the named routes where users should be redirected under
    | specific scenarios.
    |
    | 'login' => The route name to redirect unauthorized guests when attempting
    |            to access protected admin pages.
    |
    */
    'redirects' => [
        'login' => 'admin.login',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authorization Middleware
    |--------------------------------------------------------------------------
    |
    | The middleware responsible for verifying whether the authenticated user
    | has the required permissions/roles to access the admin resources.
    |
    */
    'authorize_middleware' => 'authorize'

];
