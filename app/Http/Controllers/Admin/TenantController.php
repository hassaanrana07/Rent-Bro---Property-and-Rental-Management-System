<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('user')->latest()->paginate(15);
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        // For simple setup, we might want to select an existing user or create a new one
        // Usually, a tenant is a User with a Tenant profile.
        $users = User::whereDoesntHave('tenantProfile')
            ->whereHas('role', function ($q) {
                $q->where('slug', 'tenant'); })
            ->get();

        return view('admin.tenants.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'phone' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'status' => 'required|in:active,inactive,pending',
        ]);

        // 1. Find or create tenant role
        $role = Role::where('slug', 'tenant')->first();
        if (!$role) {
            $role = Role::create(['name' => 'Tenant', 'slug' => 'tenant']);
        }

        // 2. Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        // 3. Create Tenant Profile
        Tenant::create([
            'user_id' => $user->id,
            'emergency_contact' => $request->emergency_contact,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant created successfully.');
    }

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'status' => 'required|in:active,inactive,pending',
        ]);

        $tenant->user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $tenant->update([
            'emergency_contact' => $request->emergency_contact,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant updated successfully.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}
