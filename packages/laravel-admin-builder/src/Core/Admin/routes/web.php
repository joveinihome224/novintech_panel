<?php

use Illuminate\Support\Facades\Route;
use NovinTech\AdminBuilder\Core\Admin\app\Http\Controllers\AdminController;



Route::get('/', [AdminController::class, 'index'])
    ->name('index');
