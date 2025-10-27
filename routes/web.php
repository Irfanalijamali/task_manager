<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

// Login, Register, Logout Routes
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Only logged in users can access task pages
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);
});
