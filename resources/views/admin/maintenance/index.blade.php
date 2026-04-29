@extends('layouts.admin')

@section('title', 'Maintenance')
@section('header', 'Maintenance Requests')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Service Requests</h3>
            <a href="{{ route('admin.maintenance.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> New Request
            </a>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Property / Unit</th>
                    <th>Tenant</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $request->title }}</div>
                            <div style="font-size: 11px; color: var(--gray);">Submitted: {{ $request->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $request->unit->property->name ?? 'N/A' }}</div>
                            <div style="font-size: 11px; color: var(--gray);">Unit: {{ $request->unit->unit_number ?? 'N/A' }}</div>
                        </td>
                        <td>{{ $request->tenant->user->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $priorityColors = [
                                    'low' => '#6B7280',
                                    'medium' => '#3B82F6',
                                    'high' => '#F59E0B',
                                    'urgent' => '#EF4444'
                                ];
                            @endphp
                            <span style="display: inline-flex; align-items: center; gap: 5px; font-weight: 600; font-size: 12px; color: {{ $priorityColors[$request->priority] ?? '#000' }};">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $priorityColors[$request->priority] ?? '#000' }};"></span>
                                {{ ucfirst($request->priority) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $request->status == 'completed' ? 'success' : ($request->status == 'in_progress' ? 'info' : ($request->status == 'open' ? 'warning' : 'secondary')) }}">
                                {{ str_replace('_', ' ', ucfirst($request->status)) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.maintenance.edit', $request->id) }}" class="btn-action">
                                    <i data-lucide="edit-3" style="width: 14px;"></i>
                                </a>
                                <form action="{{ route('admin.maintenance.destroy', $request->id) }}" method="POST" onsubmit="return confirm('Delete this request?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action" style="background: #FFF5F5; color: #C53030; border: none; cursor: pointer;">
                                        <i data-lucide="trash-2" style="width: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @if($requests->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray);">No maintenance requests found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
        
        @if($requests->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection
