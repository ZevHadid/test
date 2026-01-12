<?php

// This file defines the web routes for the application.
// These routes are loaded by the RouteServiceProvider.

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// The main home page route
Route::get('/', function () {
    return view('home');
});

// Routes for user registration
Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);

// Routes for user login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Route for user logout
Route::get('/logout', [AuthController::class, 'logout']);
