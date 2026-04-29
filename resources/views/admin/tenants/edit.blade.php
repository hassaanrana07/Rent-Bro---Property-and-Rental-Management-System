@extends('layouts.admin')

@section('title', 'Edit Tenant')
@section('header', 'Edit Tenant Profile')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Tenant: {{ $tenant->user->name }}</h3>
            <a href="{{ route('admin.tenants.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to
                List</a>
        </div>

        <form action="{{ route('admin.tenants.update', $tenant->id) }}" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                    <input type="text" name="name" class="admin-input" required
                        value="{{ old('name', $tenant->user->name) }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address (Read-only)</label>
                    <input type="email" class="admin-input" value="{{ $tenant->user->email }}" disabled
                        style="background: #f5f5f5;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Phone Number</label>
                    <input type="text" name="phone" class="admin-input" value="{{ old('phone', $tenant->user->phone) }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Emergency Contact</label>
                    <input type="text" name="emergency_contact" class="admin-input"
                        value="{{ old('emergency_contact', $tenant->emergency_contact) }}">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                <select name="status" class="admin-input" required>
                    <option value="active" {{ $tenant->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ $tenant->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="inactive" {{ $tenant->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Update Tenant Profile</button>
            </div>
        </form>
    </div>
@endsection
