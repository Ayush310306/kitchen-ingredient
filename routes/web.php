<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChefAuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('chef.login');
});

// CHEF AUTHENTICATION

Route::middleware('guest:chef')->group(function () {
    if (Auth::guard('chef')->check()) {
    return redirect()->route('inventory.public');
}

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

// CHEF DASHBOARD AND INVENTORY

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

// ADMIN AUTHENTICATION

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// ADMIN DASHBOARD

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin can also record usage on behalf of a chef.
    Route::post('/admin/usage', [DashboardController::class, 'store'])
        ->name('admin.usage.store');
});
