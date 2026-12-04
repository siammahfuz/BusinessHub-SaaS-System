<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials + ['status' => 'active'], $remember)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records or the account is inactive.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->forget('admin_tenant_id');

        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();
        $logger->log('auth.login', 'User signed in');

        if ($user->isPlatformUser()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->tenant?->isSuspended()) {
            Auth::logout();

            return back()->withErrors(['email' => 'This business workspace is suspended. Contact platform support.']);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
