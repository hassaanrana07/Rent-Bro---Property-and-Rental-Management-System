@extends('layouts.admin')

@section('title', 'Inquiry Details')
@section('header', 'View Inquiry')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <a href="{{ route('admin.inquiries.index') }}" class="btn"
            style="margin-bottom: 20px; background: #f0f0f0; color: #333; display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 18px;"></i> Back to Inquiries
        </a>

        <div class="admin-card">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Inquiry from {{ $inquiry->name }}</h3>
                @if($inquiry->status == 'new')
                    <span class="badge" style="background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">NEW
                        REQUEST</span>
                @elseif($inquiry->status == 'contacted')
                    <span class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">CONTACTED</span>
                @else
                    <span class="badge" style="background: #f0fdf4; color: #166534; border: 1px solid #dcfce7;">CLOSED</span>
                @endif
            </div>

            <div style="padding: 30px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
                    <div>
                        <label
                            style="display: block; font-size: 13px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700;">Prospect
                            Name</label>
                        <div style="font-size: 18px; font-weight: 700;">{{ $inquiry->name }}</div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 13px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700;">Email
                            Address</label>
                        <div style="font-size: 18px; font-weight: 700; color: var(--primary);">{{ $inquiry->email }}</div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 13px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700;">Interested
                            Property</label>
                        <div style="font-size: 16px; font-weight: 600;">{{ $inquiry->property->name ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 13px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700;">Date
                            Received</label>
                        <div style="font-size: 16px; font-weight: 600;">
                            {{ $inquiry->created_at->format('F d, Y \a\t h:i A') }}</div>
                    </div>
                </div>

                <div
                    style="background: #f9f9f9; padding: 30px; border-radius: 20px; border: 1px solid #eee; margin-bottom: 40px;">
                    <label
                        style="display: block; font-size: 13px; color: var(--gray); margin-bottom: 15px; text-transform: uppercase; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 10px;">Message</label>
                    <div style="font-size: 16px; line-height: 1.8; color: #444; white-space: pre-line;">
                        {{ $inquiry->message ?: 'No message provided.' }}
                    </div>
                </div>

                <div style="display: flex; gap: 20px; align-items: center; border-top: 1px solid #eee; padding-top: 30px;">
                    <form action="{{ route('admin.inquiries.update_status', $inquiry->id) }}" method="POST"
                        style="flex: 1; display: flex; align-items: center; gap: 15px;">
                        @csrf
                        @method('PUT')
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Update Status</label>
                            <select name="status" class="admin-input">
                                <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>Mark as New</option>
                                <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>Mark as
                                    Contacted</option>
                                <option value="closed" {{ $inquiry->status == 'closed' ? 'selected' : '' }}>Mark as Closed
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-top: 25px;">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
