<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;

Route::prefix('auth')->group(function () {


    Route::post('login', [UserController::class, 'login']);
    Route::post('register', [UserController::class, 'register']);


    Route::middleware('auth:api')->group(function () {

        Route::post('logout', [UserController::class, 'logout']);
        Route::put('update', [UserController::class, 'updateProfile']);
        Route::post('refresh', [UserController::class, 'refresh']);
        Route::get('me', [UserController::class, 'me']);
        Route::post('changeRole', [UserController::class, 'changeRole']);
        Route::get('alluser', [UserController::class, 'getUsersWithRoles']);


        Route::get('/product', [ProductController::class, 'index'])
            ->middleware('check.permission:view products');

        Route::get('/product/{id}', [ProductController::class, 'show'])
            ->middleware('check.permission:view products');

        Route::post('/product', [ProductController::class, 'store'])
            ->middleware('check.permission:create products');

        Route::match(['post', 'put'], '/product/{id}', [ProductController::class, 'update'])
            ->middleware('check.permission:update products');

        Route::delete('/productsoft/{id}', [ProductController::class, 'softDelete'])
            ->middleware('check.permission:delete products');

        Route::delete('/producthard/{id}', [ProductController::class, 'hardDelete'])
            ->middleware('check.permission:delete products');

        Route::get('/allproduct', [ProductController::class, 'getAllProducts'])
            ->middleware('check.permission:delete products');

        Route::put('/productActive/{id}', [ProductController::class, 'updateActive'])
            ->middleware('check.permission:update active');

        Route::put('/productDefault/{id}', [ProductController::class, 'updateDefault'])
            ->middleware('check.permission:update isdefault');
    });
});
