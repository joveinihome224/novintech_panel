<?php

use Illuminate\Support\Facades\Route;
use NovinTech\AdminBuilder\Core\Dashboard\app\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('index');
