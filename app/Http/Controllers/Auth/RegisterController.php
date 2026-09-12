<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuthRateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $this->validator($request->all())->validate();

        $user = $this->create($validated);

        app(AuthRateLimiter::class)->clearRequest($request);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your account has been successfully created',
                'redirect' => route('login'),
            ], 201);
        }

        return redirect()->back()->with('signup_success', 'Your account has been successfully created');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25', 'unique:users,phone', 'regex:/^[\+0-9\s\-\(\)]+$/'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);
    }

    protected function create(array $data)
    {
        // Default to 'tenant' role
        $role = Role::where('slug', 'tenant')->first();

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role_id' => $role ? $role->id : null,
            'status' => 'active',
        ]);
    }
}
