<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index()
    {
        $team = User::with('role')->latest()->paginate(15);

        return view('admin.team.index', compact('team'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.team.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive,pending',
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(Str::random(16)),
            'role_id' => $request->role_id,
            'status' => $request->status,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Team member registered successfully.');
    }

    public function edit(User $team)
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.team.edit', compact('team', 'roles'));
    }

    public function update(Request $request, User $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($team->id)],
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive,pending',
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
        ]);

        $data = $request->only(['name', 'email', 'role_id', 'status', 'phone']);

        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(User $team)
    {
        if ($team->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member removed successfully.');
    }
}
