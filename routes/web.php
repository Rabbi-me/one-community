<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Authentication
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::get('/user-login', [AuthController::class, 'userLoginForm'])->name('user-login');
Route::post('/login', [AuthController::class, 'loginSubmit']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/users', [AuthController::class, 'allUsers'])->name('users');
    Route::delete('/users/{user}', [AuthController::class, 'deleteUser'])->name('users.delete');
});

Route::get('/profile', [AuthController::class, 'profile'])->name('profile');

// Pages
Route::get('/', function () {
    $users = \App\Models\User::where('email', '!=', 'admin@gmail.com')->latest()->get();
    return view('home', compact('users'));
})->name('home');

Route::get('/home', function () {
    $users = \App\Models\User::where('email', '!=', 'admin@gmail.com')->latest()->get();
    return view('home', compact('users'));
});

Route::get('/about', function () {
    return view('index', ['title' => 'About Us']);
})->name('about');

Route::get('/contact', function () {
    return view('index', ['title' => 'Contact Us']);
})->name('contact');

Route::get('/welcome', function() {
    return view('welcome');
});