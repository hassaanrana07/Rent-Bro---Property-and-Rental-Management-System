<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetPin;
use App\Models\User;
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
        return view('auth.passwords.email');
    }

    public function sendResetPin(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        // Generate dynamic 5-digit PIN (allows test override via env if configured)
        $pin = env('PASSWORD_RESET_FIXED_PIN') ?: sprintf('%05d', random_int(10000, 99999));

        // Delete old pins
        PasswordResetPin::where('email', $request->email)->where('user_type', 'user')->delete();

        // Store new PIN
        PasswordResetPin::create([
            'email' => $request->email,
            'pin' => $pin,
            'user_type' => 'user',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Safely send or log the email
        try {
            Mail::send('emails.reset-pin', ['user' => $user, 'pin' => $pin], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Your RentBro Password Reset PIN');
            });
        } catch (\Throwable $e) {
            Log::warning('Password reset email delivery failed: '.$e->getMessage());
        }

        Log::info("Password reset PIN generated for {$user->email}: {$pin}");

        $statusMsg = (app()->environment('local') && env('SHOW_RESET_PIN_IN_SESSION', false))
            ? "We have emailed your password reset PIN! (Development PIN: {$pin})"
            : 'We have emailed your password reset PIN to your registered address.';

        return redirect()->route('password.verify-pin', ['email' => $request->email])
            ->with('status', $statusMsg);
    }

    public function showPinForm(Request $request)
    {
        return view('auth.passwords.verify');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'pin' => 'required|string|digits:5',
        ]);

        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'user')
            ->first();

        if (! $pinRecord || $pinRecord->isExpired()) {
            return back()->withErrors(['pin' => 'The PIN is invalid or has expired.']);
        }

        // If valid, show reset form with pin and email passed
        return view('auth.passwords.reset', [
            'email' => $request->email,
            'pin' => $request->pin,
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|exists:users,email',
            'pin' => 'required|string|digits:5',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);

        // Re-verify PIN to be secure (stateless)
        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'user')
            ->first();

        if (! $pinRecord || $pinRecord->isExpired()) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'The PIN has expired. Please try again.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        // Delete the PIN
        $pinRecord->delete();

        app(AuthRateLimiter::class)->clearRequest($request);

        return redirect()->route('login')
            ->with('status', 'Your password has been reset!');
    }
}
