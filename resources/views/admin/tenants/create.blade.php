@extends('layouts.admin')

@section('title', 'Add Tenant')
@section('header', 'Add New Tenant')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Tenant Information</h3>
            <a href="{{ route('admin.tenants.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to
                List</a>
        </div>

        <form action="{{ route('admin.tenants.store') }}" method="POST" style="padding: 24px;">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                    <input type="text" name="name" class="admin-input" required value="{{ old('name') }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                    <input type="email" name="email" class="admin-input" required value="{{ old('email') }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Password</label>
                    <input type="password" name="password" class="admin-input" required>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Phone Number</label>
                    <input type="text" name="phone" class="admin-input" value="{{ old('phone') }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Emergency Contact</label>
                    <input type="text" name="emergency_contact" class="admin-input" value="{{ old('emergency_contact') }}"
                        placeholder="Name / Phone">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" class="admin-input" required>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Create Tenant Profile</button>
            </div>
        </form>
    </div>
@endsection
