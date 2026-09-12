@extends('layouts.admin')

@section('title', 'Add Team Member')
@section('header', 'Add New Team Member')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.team.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Team</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 650px;">
        <div style="padding: 22px 28px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: var(--text-primary);">Team Member Credentials</h3>
            <p style="margin: 4px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Assign an authorized manager or agent role</p>
        </div>

        <form action="{{ route('admin.team.store') }}" method="POST" style="padding: 28px;">
            @csrf

            <div style="margin-bottom: 20px;">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="admin-input" required placeholder="e.g. Tariq Mehmood" value="{{ old('name') }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="admin-input" required placeholder="tariq@rentbro.com" value="{{ old('email') }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Phone Number (Optional)</label>
                <input type="tel" name="phone" class="admin-input" placeholder="+92 300 1234567" value="{{ old('phone') }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label class="form-label">Assigned Role *</label>
                <select name="role_id" class="admin-input" required>
                    <option value="">Select Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 26px;">
                <label class="form-label">Account Status</label>
                <select name="status" class="admin-input">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 14px; font-weight: 600;">
                Register Team Member
            </button>
        </form>
    </div>
@endsection
