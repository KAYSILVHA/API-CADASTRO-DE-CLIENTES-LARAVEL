<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

//Route::get('/users', [UserController::class, 'index']);
//Route::get('/users', [UserController::class, 'show']);
//Route::post('/users', [UserController::class, 'store']);
//Route::put('/users', [UserController::class, 'update']);
//Route::delete('/users', [UserController::class, 'delete']);

Route::apiResource('/users', UserController::class);
