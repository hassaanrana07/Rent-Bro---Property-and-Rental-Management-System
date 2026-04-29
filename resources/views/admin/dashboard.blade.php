@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'System Overview')

@section('content')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">TOTAL PROPERTIES</div>
            <div class="stat-value">{{ $stats['properties'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">TOTAL UNITS</div>
            <div class="stat-value">{{ $stats['units'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">ACTIVE TENANTS</div>
            <div class="stat-value">{{ $stats['tenants'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">TOTAL REVENUE (REVENUE)</div>
            <div class="stat-value">${{ number_format($stats['payments']) }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Recent Inquiries -->
        <div class="admin-card">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 18px;">Recent Inquiries</h3>
                <a href="{{ route('admin.inquiries.index') }}"
                    style="color: var(--primary); font-size: 14px; font-weight: 700;">View All</a>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Property</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latest_inquiries as $inquiry)
                            <tr>
                                <td>{{ $inquiry->name }}</td>
                                <td>{{ $inquiry->property->name ?? 'General' }}</td>
                                <td><span
                                        class="badge badge-{{ $inquiry->status == 'new' ? 'danger' : 'success' }}">{{ $inquiry->status }}</span>
                                </td>
                                <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                        @if($latest_inquiries->isEmpty())
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: var(--gray);">No recent
                                    inquiries
                                    found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Maintenance Alerts -->
        <div class="admin-card">
            <div style="padding: 24px; border-bottom: 1px solid var(--border);">
                <h3 style="margin: 0; font-size: 18px;">Critical Alerts</h3>
            </div>
            <div style="padding: 24px;">
                <div
                    style="background: #FFF4E5; border-radius: 12px; padding: 20px; border-left: 4px solid #FF9800; margin-bottom: 15px;">
                    <div style="font-weight: 700; color: #856404; margin-bottom: 5px;">{{ $stats['maintenance'] }} Open
                        Maintenance</div>
                    <div style="font-size: 14px; color: #856404;">Requests pending resolution across yours properties.</div>
                </div>
                <div style="background: #FDECEB; border-radius: 12px; padding: 20px; border-left: 4px solid #E63946;">
                    <div style="font-weight: 700; color: #721C24; margin-bottom: 5px;">{{ $stats['inquiries'] }} Unread
                        Inquiries</div>
                    <div style="font-size: 14px; color: #721C24;">New potential tenants waiting for response.</div>
                </div>
            </div>
        </div>
    </div>
@endsection
