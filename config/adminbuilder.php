<?php
return [

    /*
    |--------------------------------------------------------------------------
    | Admin Guard
    |--------------------------------------------------------------------------
    |
    | Guard used for admin authentication.
    | You may change this to any guard defined in auth.php.
    |
    */

    'guard' => 'admin',
    'redirects' => [
        'login' => 'admin.login',
    ],
    'authorize_middleware' => 'authorize'

];
