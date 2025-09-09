<?php

use App\Http\Controllers\usercontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->get('/fetchusers', [usercontroller::class, 'show']);

Route::post('/login', [usercontroller::class, 'login']);
Route::post('/register', [usercontroller::class, 'store']);
Route::post('/user/verify', [usercontroller::class, 'verify']);
