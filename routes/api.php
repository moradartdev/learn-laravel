<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('welcome', function
(){
 
return '<h1>Welcome to the API</h1>';
});

Route::get('apiUser',[UserController::class,'getUser']);