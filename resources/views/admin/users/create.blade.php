@extends('layouts.admin')

@section('title', 'Add User')
@section('header', 'Add New User')

@section('content')
    <div class="admin-card" style="max-width: 600px;">
        <form action="{{ route('admin.users.store') }}" method="POST" style="padding: 24px;">
            @csrf

            <div style="margin-bottom: 20px;">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="admin-input" required value="{{ old('name') }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="admin-input" required value="{{ old('email') }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="admin-input" required minlength="8">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Role</label>
                <select name="role_id" class="admin-input" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Status</label>
                <select name="status" class="admin-input">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Create User</button>
        </form>
    </div>
@endsection
