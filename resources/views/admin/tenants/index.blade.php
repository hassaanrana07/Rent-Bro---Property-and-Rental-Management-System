@extends('layouts.admin')

@section('title', 'Tenants')
@section('header', 'Tenant Management')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">All Tenants</h3>
            <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> Add Tenant
            </a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Tenant Details</th>
                        <th>Phone</th>
                        <th>Emergency Contact</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                        <tr>
                            <td>
                                <div style="font-weight: 700;">{{ $tenant->user->name }}</div>
                                <div style="font-size: 12px; color: var(--gray);">{{ $tenant->user->email }}</div>
                            </td>
                            <td>{{ $tenant->user->phone ?? 'N/A' }}</td>
                            <td>{{ $tenant->emergency_contact ?? 'N/A' }}</td>
                            <td>
                                <span
                                    class="badge badge-{{ $tenant->status == 'active' ? 'success' : ($tenant->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="btn-action">
                                        <i data-lucide="edit-3" style="width: 14px;"></i>
                                    </a>
                                    <form action="{{ route('admin.tenants.destroy', $tenant->id) }}" method="POST"
                                        onsubmit="return confirm('Archive this tenant?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action"
                                            style="background: #FFF5F5; color: #C53030; border: none; cursor: pointer;">
                                            <i data-lucide="trash-2" style="width: 14px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($tenants->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--gray);">No tenants found.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if($tenants->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $tenants->links() }}
            </div>
        @endif
    </div>
@endsection
