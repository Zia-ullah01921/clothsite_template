<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/',[MainController::class,'index'])->name('index');
Route::get('/contact',[MainController::class,'contact'])->name('contact');
Route::get('/login-register',[UserController::class,'loginRegister'])->name('login.register');