<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Public inventory entry page
Route::get('/', [DashboardController::class, 'publicIndex'])
    ->name('inventory.public');

// Admin login page
Route::get('/admin/login', function () {

    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.login');

})->name('login');

// Process admin login
Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Admin dashboard - login required
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Save usage - public access
Route::post('/usage', [DashboardController::class, 'store'])
    ->name('usage.store');

// Recognize ingredient - public access
Route::post('/recognize-ingredient', [DashboardController::class, 'recognizeIngredient'])
    ->name('ingredient.recognize');

Route::post('/admin/logout', [AuthController::class, 'logout'])
->middleware('auth')
->name('logout');