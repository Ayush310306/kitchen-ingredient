<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChefAuthController;
use App\Http\Controllers\DashboardController;

// MAIN PAGE
Route::get('/', function () {
    return redirect()->route('chef.login');
});

// Redirect old login URLs to Chef Login
Route::get('/login', function () {
    return redirect()->route('chef.login');
})->name('login');

Route::get('/admin/login', function () {
    return redirect()->route('chef.login');
});

// CHEF AUTHENTICATION
Route::middleware('guest:chef')->group(function () {

    Route::get('/chef/register', [ChefAuthController::class, 'showRegister'])
        ->name('chef.register');

    Route::post('/chef/register', [ChefAuthController::class, 'register'])
        ->name('chef.register.submit');

    Route::get('/chef/login', [ChefAuthController::class, 'showLogin'])
        ->name('chef.login');

    Route::post('/chef/login', [ChefAuthController::class, 'login'])
        ->name('chef.login.submit');

    Route::get('/chef/forgot-password', [ChefAuthController::class, 'showForgotPassword'])
        ->name('chef.password.request');

    Route::post('/chef/forgot-password', [ChefAuthController::class, 'sendResetLink'])
        ->name('chef.password.email');

    Route::get('/chef/reset-password/{token}', [ChefAuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/chef/reset-password', [ChefAuthController::class, 'resetPassword'])
        ->name('chef.password.update');
});

// CHEF DASHBOARD
Route::middleware('auth:chef')->group(function () {

    Route::get('/chef/dashboard', [DashboardController::class, 'publicIndex'])
        ->name('inventory.public');

    Route::post('/usage', [DashboardController::class, 'store'])
        ->name('usage.store');

    Route::post('/recognize-ingredient', [DashboardController::class, 'recognizeIngredient'])
        ->name('ingredient.recognize');

    Route::post('/chef/logout', [ChefAuthController::class, 'logout'])
        ->name('chef.logout');
});
