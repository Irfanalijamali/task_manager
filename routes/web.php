<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root URL (/) to tasks list if logged in
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('tasks.index');
    }
    return redirect()->route('login');
});

// Authentication routes (login, register, logout)
Auth::routes();

// When user logs in, redirect to tasks instead of dashboard
Route::get('/home', function () {
    return redirect()->route('tasks.index');
})->name('home');

// Tasks routes - only accessible to logged-in users
Route::middleware('auth')->group(function () {
    // Resourceful routes for CRUD
    Route::resource('tasks', TaskController::class);

    // ✅ Custom route to mark a task as completed (Fix for your error)
    Route::post('/tasks/{id}/complete', [TaskController::class, 'complete'])
        ->name('tasks.complete');
});
