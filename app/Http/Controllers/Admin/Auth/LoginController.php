<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\AuthRateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            app(AuthRateLimiter::class)->clearRequest($request);
            $user = Auth::guard('admin')->user();

            AuditLog::record(
                'admin_login',
                'Administrator signed in: '.$user->name.' ('.$user->email.')',
                'Admin',
                $user->id
            );

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        AuditLog::record(
            'failed_login',
            'Failed administrative login attempt for: '.$request->email,
            'Admin'
        );

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::guard('admin')->user();

        if ($user) {
            AuditLog::record(
                'admin_logout',
                'Administrator signed out: '.$user->name.' ('.$user->email.')',
                'Admin',
                $user->id
            );
        }

        Auth::guard('admin')->logout();

        // Regenerate the CSRF token to prevent CSRF attacks, but do NOT invalidate
        // the session to preserve other guard sessions (e.g. user session).
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
