<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class ChefAuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.chef-register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:chefs,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $chef = Chef::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('chef')->login($chef);

        $request->session()->regenerate();

        return redirect()->route('inventory.public')
            ->with('success', 'Account created successfully!');
    }

    public function showLogin()
    {
        return view('auth.chef-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('chef')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('inventory.public'));
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('chef')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('chef.login');
    }

    public function showForgotPassword()
    {
        return view('auth.chef-forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::broker('chefs')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Password reset link sent to your email.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.chef-reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::broker('chefs')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Chef $chef, string $password) {
                $chef->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($chef));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('chef.login')
                ->with('success', 'Password reset successfully. Please log in.')
            : back()->withErrors(['email' => [__($status)]]);
    }
}
