<?php

use Illuminate\Support\Facades\Route;
use App\Interfaces\Http\Controllers\Auth\UserController;

Route::get('/', function () {
    return view('auth.forgot');
});

Route::post('/users', [UserController::class, 'store']);