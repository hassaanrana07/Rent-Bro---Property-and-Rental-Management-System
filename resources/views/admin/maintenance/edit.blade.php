@extends('layouts.admin')

@section('title', 'Edit Maintenance Request')
@section('header', 'Update Service Request')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Request #{{ $maintenanceRequest->id }}</h3>
            <a href="{{ route('admin.maintenance.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to List</a>
        </div>

        <form action="{{ route('admin.maintenance.update', $maintenanceRequest->id) }}" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Unit</label>
                    <select name="unit_id" class="admin-input" required>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ $maintenanceRequest->unit_id == $unit->id ? 'selected' : '' }}>
                                {{ $unit->property->name }} - {{ $unit->unit_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tenant</label>
                    <select name="tenant_id" class="admin-input" required>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ $maintenanceRequest->tenant_id == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Issue Title</label>
                <input type="text" name="title" class="admin-input" required value="{{ old('title', $maintenanceRequest->title) }}">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Description</label>
                <textarea name="description" class="admin-input" rows="4" required>{{ old('description', $maintenanceRequest->description) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Priority</label>
                    <select name="priority" class="admin-input" required>
                        <option value="low" {{ $maintenanceRequest->priority == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ $maintenanceRequest->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ $maintenanceRequest->priority == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ $maintenanceRequest->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" class="admin-input" required>
                        <option value="open" {{ $maintenanceRequest->status == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ $maintenanceRequest->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ $maintenanceRequest->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="on_hold" {{ $maintenanceRequest->status == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Update Request Status</button>
            </div>
        </form>
    </div>
@endsection
