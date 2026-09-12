@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('header', 'Permanent System Audit Trail')

@section('content')
<div class="admin-card">
    <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">System Audit Trail</h3>
                <span class="badge badge-success" style="font-size: 11px; padding: 3px 8px;">Permanent &bull; Read-Only</span>
            </div>
            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Authoritative ledger of authentication, property, sales, and financial activities ({{ $totalLogsCount }} entries)</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('admin.audit-logs.export', array_merge(request()->all(), ['format' => 'csv'])) }}" class="btn" style="background: #FFFBEB; border: 1px solid var(--primary); color: #92400E; padding: 9px 16px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: var(--primary);"></i>
                <span>Download CSV</span>
            </a>
            <a href="{{ route('admin.audit-logs.export', array_merge(request()->all(), ['format' => 'pdf'])) }}" target="_blank" class="btn btn-primary" style="padding: 9px 18px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                <span>Download PDF Report</span>
            </a>
        </div>
    </div>

    <!-- Filters Toolbar -->
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" style="padding: 20px 30px; border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.015);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; align-items: center;">
            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Activity Action</label>
                <select name="action" class="admin-input" style="height: 40px; font-size: 12.5px;">
                    <option value="">All Actions</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $act)) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Module / Entity</label>
                <select name="entity_type" class="admin-input" style="height: 40px; font-size: 12.5px;">
                    <option value="">All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('entity_type') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="admin-input" style="height: 40px; font-size: 12.5px;">
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="admin-input" style="height: 40px; font-size: 12.5px;">
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Search Keyword</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Action, name, text..." class="admin-input" style="height: 40px; font-size: 12.5px;">
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: transparent; margin-bottom: 4px;">Filter</label>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="height: 40px; padding: 0 16px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; flex: 1; justify-content: center;">
                        <i data-lucide="filter" style="width: 15px; height: 15px;"></i>
                        <span>Filter</span>
                    </button>
                    @if(request()->hasAny(['action', 'entity_type', 'date_from', 'date_to', 'search']))
                        <a href="{{ route('admin.audit-logs.index') }}" class="btn" style="height: 40px; padding: 0 14px; font-size: 13px; background: rgba(239,68,68,0.12); color: #ef4444; border: 1px solid rgba(239,68,68,0.25); display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="Reset filters">
                            <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 140px;">Timestamp</th>
                    <th style="width: 130px;">Action</th>
                    <th style="width: 110px;">Module</th>
                    <th>Activity Description</th>
                    <th style="width: 160px;">Officer / Actor</th>
                    <th style="width: 120px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>
                            <div style="font-weight: 700; font-size: 12.5px; color: var(--text-primary);">
                                {{ $log->created_at?->format('d M, Y') ?? '-' }}
                            </div>
                            <div style="font-size: 11px; color: var(--text-muted);">
                                {{ $log->created_at?->format('H:i:s') ?? '' }}
                            </div>
                        </td>
                        <td>
                            @php
                                $badgeClass = match(true) {
                                    str_contains($log->action, 'create') => 'badge-success',
                                    str_contains($log->action, 'update') => 'badge-info',
                                    str_contains($log->action, 'delete') => 'badge-danger',
                                    str_contains($log->action, 'login') => 'badge-warning',
                                    default => 'badge-info'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="font-size: 11px;">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 600; font-size: 12px; color: var(--text-muted);">
                                {{ $log->entity_type ?: 'System' }}
                            </span>
                            @if($log->entity_id)
                                <div style="font-size: 11px; font-family: monospace; color: var(--primary);">#{{ $log->entity_id }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-size: 13px; color: var(--text-primary); line-height: 1.4;">
                                {{ $log->description }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 700; font-size: 12.5px; color: var(--text-primary);">
                                {{ $log->admin_name ?: 'System Process' }}
                            </div>
                            @if($log->admin_id)
                                <div style="font-size: 11px; color: var(--text-muted);">ID: #ADM-{{ $log->admin_id }}</div>
                            @endif
                        </td>
                        <td>
                            <code style="font-size: 11.5px; color: var(--text-muted);">{{ $log->ip_address ?: '127.0.0.1' }}</code>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <i data-lucide="shield" style="width: 36px; height: 36px; margin-bottom: 8px; opacity: 0.5;"></i>
                            <div>No audit records match your query.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div style="padding: 20px 30px; border-top: 1px solid var(--border);">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
