<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the showroom login screen.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt with rate limiting and active-account checks.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('warning', "Too many login attempts. Please try again in {$seconds} seconds.");
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        $user = Auth::user();

        if (! $user->is_active || ($user->role && ! $user->role->is_active)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Your account is inactive. Please contact the administrator.');
        }

        if (! $user->hasPermission('auth.login')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Your role does not have Login Access. Please contact the administrator.');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $landingRoute = match (true) {
            $user->hasPermission('dashboard.view') => 'dashboard',
            $user->hasPermission('pos.view') => 'pos.index',
            $user->hasPermission('pos.sales') => 'pos.sales',
            $user->hasPermission('reports.daily') => 'reports.daily',
            $user->hasPermission('bike-sales.view') => 'bike-sales.index',
            $user->hasPermission('customer-ledger.view') => 'customer-ledger.index',
            $user->hasPermission('inventory.view') => 'inventory.index',
            $user->hasPermission('spare-parts.view') => 'spare-parts.index',
            $user->hasPermission('customers.view') => 'customers.index',
            $user->hasPermission('bike-models.view') => 'bike-models.index',
            $user->hasPermission('users.view') => 'users.index',
            $user->hasPermission('roles.view') => 'roles.index',
            default => 'password.edit',
        };

        $intended = $request->session()->get('url.intended');
        if ($intended && rtrim((string) parse_url($intended, PHP_URL_PATH), '/') === '' && ! $user->hasPermission('dashboard.view')) {
            $request->session()->forget('url.intended');
        }

        return redirect()
            ->intended(route($landingRoute))
            ->with('success', "Welcome back, {$user->name}!");
    }

    /**
     * Show the Change Password form for the authenticated user.
     */
    public function showChangePasswordForm(): View
    {
        return view('auth.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).+$/',
                'confirmed',
            ],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.regex' => 'New password must contain at least 1 uppercase letter, 1 number, and 1 special character.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Log the user out and invalidate the session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('info', 'You have been signed out.');
    }
}
