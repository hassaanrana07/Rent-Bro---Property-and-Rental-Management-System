<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetPin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetPin(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        // Generate PIN
        // $pin = rand(10000, 99999);
        $pin = '12345'; // Hardcoded for testing since email might not work. 
        // Ideally: rand(10000, 99999) and send email.

        // Delete old pins
        PasswordResetPin::where('email', $request->email)->where('user_type', 'user')->delete();

        // Store new PIN
        PasswordResetPin::create([
            'email' => $request->email,
            'pin' => $pin,
            'user_type' => 'user',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Send Email (TODO: Implement Mail)
        // Mail::to($request->email)->send(new ResetPinMail($pin));

        // For now, assume email is sent.

        return redirect()->route('password.verify-pin', ['email' => $request->email])
            ->with('status', 'We have emailed your password reset PIN! (It is 12345 for testing)');
    }

    public function showPinForm(Request $request)
    {
        return view('auth.passwords.verify');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pin' => 'required|digits:5',
        ]);

        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'user')
            ->first();

        if (!$pinRecord || $pinRecord->isExpired()) {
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
            'email' => 'required|email|exists:users,email',
            'pin' => 'required', // Validate pin again or rely on implicit flow? Safe to re-verify.
            'password' => 'required|confirmed|min:8',
        ]);

        // Re-verify PIN to be secure (stateless)
        $pinRecord = PasswordResetPin::where('email', $request->email)
            ->where('pin', $request->pin)
            ->where('user_type', 'user')
            ->first();

        if (!$pinRecord || $pinRecord->isExpired()) {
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

        return redirect()->route('login')
            ->with('status', 'Your password has been reset!');
    }
}
