@extends('layouts.admin')

@section('title', 'Property Inquiries')
@section('header', 'Recent Inquiries')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Inquiry Requests</h3>
            <span class="badge badge-primary">{{ $inquiries->total() }} Total</span>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Prospect Details</th>
                    <th>Property</th>
                    <th>Status</th>
                    <th>Received At</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $inquiry)
                    <tr>
                        <td>
                            <a href="{{ route('admin.inquiries.show', $inquiry->id) }}" style="text-decoration: none;">
                                <div style="font-weight: 700; color: var(--dark);">{{ $inquiry->name }}</div>
                                <div style="font-size: 13px; color: var(--gray);"><i data-lucide="mail"
                                        style="width: 12px; vertical-align: middle;"></i> {{ $inquiry->email }}</div>
                            </a>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $inquiry->property->name ?? 'Deleted Property' }}</div>
                            <div style="font-size: 11px; color: var(--gray);">ID: #{{ $inquiry->property_id }}</div>
                        </td>
                        <td>
                            @if($inquiry->status == 'new')
                                <span class="badge"
                                    style="background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">New</span>
                            @elseif($inquiry->status == 'contacted')
                                <span class="badge"
                                    style="background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">Contacted</span>
                            @else
                                <span class="badge"
                                    style="background: #f0fdf4; color: #166534; border: 1px solid #dcfce7;">Closed</span>
                            @endif
                        </td>
                        <td>{{ $inquiry->created_at->format('M d, Y') }} <br> <span
                                style="font-size: 11px; color: #aaa;">{{ $inquiry->created_at->diffForHumans() }}</span></td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center;">
                                <form action="{{ route('admin.inquiries.update_status', $inquiry->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()"
                                        style="padding: 5px 10px; border-radius: 8px; border: 1px solid #ddd; font-size: 12px; cursor: pointer;">
                                        <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>
                                            Contacted</option>
                                        <option value="closed" {{ $inquiry->status == 'closed' ? 'selected' : '' }}>Closed
                                        </option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST"
                                    onsubmit="return confirm('Permanently delete this inquiry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background: #FDECEB; color: var(--primary); border: none; padding: 8px; border-radius: 8px; cursor: pointer;">
                                        <i data-lucide="trash-2" style="width: 18px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if($inquiries->isEmpty())
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 60px; color: var(--gray);">
                            <i data-lucide="message-square"
                                style="width: 48px; height: 48px; opacity: 0.2; margin-bottom: 15px;"></i>
                            <p>No inquiries found in the system.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($inquiries->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>
@endsection
