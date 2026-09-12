@extends('layouts.admin')

@section('title', 'Create Lease')
@section('header', 'New Lease Agreement')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Lease Details</h3>
            <a href="{{ route('admin.leases.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to
                List</a>
        </div>

        <form action="{{ route('admin.leases.store') }}" method="POST" style="padding: 24px;">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Select Tenant</label>
                    <select name="tenant_id" class="admin-input" required>
                        <option value="">Choose Tenant...</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}">{{ $tenant->user->name }} ({{ $tenant->user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Select Unit</label>
                    <select name="unit_id" class="admin-input" required>
                        <option value="">Choose Vacant Unit...</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->property->name }} - {{ $unit->unit_number }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Start Date</label>
                    <input type="date" name="start_date" class="admin-input" required>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">End Date</label>
                    <input type="date" name="end_date" class="admin-input" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Monthly Rent (PKR)</label>
                    <input type="number" name="monthly_rent" class="admin-input" required placeholder="e.g. 15000">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Deposit Amount (PKR)</label>
                    <input type="number" name="deposit_amount" class="admin-input" required placeholder="e.g. 30000">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                <select name="status" class="admin-input" required>
                    <option value="pending">Pending</option>
                    <option value="active">Active</option>
                </select>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Create Lease Agreement</button>
            </div>
        </form>
    </div>
@endsection
