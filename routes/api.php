<?php

use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::post('/registration', [\App\Http\Controllers\UserController::class, "register"]);
Route::post('/authorization', [\App\Http\Controllers\UserController::class, "login"]);
Route::get('/logout', [\App\Http\Controllers\UserController::class, "logout"]);
Route::get('/me', [\App\Http\Controllers\UserController::class, "me"]);
Route::get("/videos", [VideoController::class, "index"]);
Route::get("/videos/{video}", [VideoController::class, "show"]);
Route::get('/channels/{nickname}', [\App\Http\Controllers\UserController::class, "index"]);
