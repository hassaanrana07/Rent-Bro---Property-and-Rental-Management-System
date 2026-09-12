<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PasswordResetPin;
use App\Services\AuthRateLimiter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('admin.auth.passwords.email');
    }

    public function sendResetPin(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        // Generate dynamic 5-digit PIN (allows test override via env if configured)
        $pin = env('PASSWORD_RESET_FIXED_PIN') ?: sprintf('%05d', random_int(10000, 99999));

        // Delete old pins
        PasswordResetPin::where('email', $request->email)->where('user_type', 'admin')->delete();

        // Store new PIN
        PasswordResetPin::create([
            'email' => $request->email,
            'pin' => $pin,
            'user_type' => 'admin',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Safely send or log the email
        try {
            Mail::send('emails.reset-pin', ['user' => $admin, 'pin' => $pin], function ($message) use ($admin) {
                $message->to($admin->email, $admin->name)
                    ->subject('Your RentBro Admin Password Reset PIN');
            });
        } catch (\Throwable $e) {
            Log::warning('Admin password reset email delivery failed: '.$e->getMessage());
        }

        Log::info("Admin password reset PIN generated for {$admin->email}: {$pin}");

        $statusMsg = (app()->environment('local') && env('SHOW_RESET_PIN_IN_SESSION', false))
            ? "We have emailed your password reset PIN! (Development PIN: {$pin})"
            : 'We have emailed your password reset PIN to your registered address.';

        return redirect()->route('admin.password.verify-pin', ['email' => $request->email])
            ->with('status', $statusMsg);
    }

    public function showPinForm(Request $request)
    {
        return view('admin.auth.passwords.verify');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'pin' => 'required|string|digits:5',
        ]);

        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'admin')
            ->first();

        if (! $pinRecord || $pinRecord->isExpired()) {
            return back()->withErrors(['pin' => 'The PIN is invalid or has expired.']);
        }

        // If valid, show reset form with pin and email passed
        return view('admin.auth.passwords.reset', [
            'email' => $request->email,
            'pin' => $request->pin,
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|exists:admins,email',
            'pin' => 'required|string|digits:5',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);

        // Re-verify PIN to be secure (stateless)
        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'admin')
            ->first();

        if (! $pinRecord || $pinRecord->isExpired()) {
            return redirect()->route('admin.password.request')
                ->withErrors(['email' => 'The PIN has expired. Please try again.']);
        }

        $admin = Admin::where('email', $request->email)->first();
        $admin->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        // Delete the PIN
        $pinRecord->delete();

        app(AuthRateLimiter::class)->clearRequest($request);

        return redirect()->route('admin.login')
            ->with('status', 'Your password has been reset!');
    }
}
