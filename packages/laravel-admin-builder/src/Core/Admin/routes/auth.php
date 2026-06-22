<?php

use Illuminate\Support\Facades\Route;
use NovinTech\AdminBuilder\Core\Admin\app\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'show'])
    ->middleware("admin.guest")
    ->name('login')
    ->withoutPermission();

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post')
    ->withoutPermission();

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('authorize')
    ->name('logout')
    ->withoutPermission();
