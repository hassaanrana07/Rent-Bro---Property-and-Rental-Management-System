@extends('layouts.admin')

@section('title', 'Leases')
@section('header', 'Lease Management')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Active & Pending Leases</h3>
            <a href="{{ route('admin.leases.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> Create Lease
            </a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Property / Unit</th>
                    <th>Term</th>
                    <th>Monthly Rent</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leases as $lease)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $lease->tenant->user->name ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $lease->unit->property->name ?? 'N/A' }}</div>
                            <div style="font-size: 11px; color: var(--gray);">Unit: {{ $lease->unit->unit_number ?? 'N/A' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 13px;">{{ \Carbon\Carbon::parse($lease->start_date)->format('M d, Y') }} -
                            </div>
                            <div style="font-size: 13px;">{{ \Carbon\Carbon::parse($lease->end_date)->format('M d, Y') }}</div>
                        </td>
                        <td>{{ number_format($lease->monthly_rent, 2) }}</td>
                        <td>
                            <span
                                class="badge badge-{{ $lease->status == 'active' ? 'success' : ($lease->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($lease->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.leases.edit', $lease->id) }}" class="btn-action">
                                    <i data-lucide="edit-3" style="width: 14px;"></i>
                                </a>
                                <form action="{{ route('admin.leases.destroy', $lease->id) }}" method="POST"
                                    onsubmit="return confirm('Archive this lease?');">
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
                @if($leases->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray);">No leases found.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($leases->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $leases->links() }}
            </div>
        @endif
    </div>
@endsection
