<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {return view('login');})->name('login');
    Route::get('/register', function () {return view('register');})->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('authRegister');
    Route::post('/login', [AuthController::class, 'login'])->name('authLogin');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});