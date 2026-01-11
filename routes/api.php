<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\MenusController;

Route::get('/users', [UsersController::class, 'index']);
Route::post('/users', [UsersController::class, 'store']);

Route::get('/menus', [MenusController::class, 'index']);
Route::post('/menus', [MenusController::class, 'store']);

