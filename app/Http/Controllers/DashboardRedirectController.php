<?php

namespace App\Http\Controllers;

class DashboardRedirectController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->isPlatformUser()) {
            return redirect()->route('admin.dashboard');
        }

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->route('tenant.dashboard');
    }
}
