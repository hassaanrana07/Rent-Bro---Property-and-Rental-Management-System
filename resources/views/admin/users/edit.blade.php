@extends('layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit User: ' . $user->name)

@section('content')
    <div class="admin-card" style="max-width: 600px;">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="admin-input" required value="{{ old('name', $user->name) }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="admin-input" required value="{{ old('email', $user->email) }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="admin-input" minlength="8">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Role</label>
                <select name="role_id" class="admin-input" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Status</label>
                <select name="status" class="admin-input">
                    <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Update User</button>
        </form>
    </div>
@endsection
