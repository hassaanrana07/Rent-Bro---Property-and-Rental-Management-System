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
                    <span class="badge" style="background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.4);">NEW REQUEST</span>
                @elseif($inquiry->status == 'contacted')
                    <span class="badge" style="background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.4);">CONTACTED</span>
                @elseif($inquiry->status == 'in_progress')
                    <span class="badge" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.4);">IN PROGRESS</span>
                @elseif($inquiry->status == 'resolved')
                    <span class="badge" style="background: rgba(34, 197, 94, 0.2); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.4);">RESOLVED</span>
                @else
                    <span class="badge" style="background: rgba(148, 163, 184, 0.2); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.4);">CLOSED</span>
                @endif
            </div>

            <div style="padding: 30px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 35px;">
                    <div>
                        <label
                            style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">Prospect Name</label>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text-main);">{{ $inquiry->name }}</div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">Email Address</label>
                        <div style="font-size: 16px; font-weight: 600;">
                            <a href="mailto:{{ $inquiry->email }}" style="color: var(--primary); text-decoration: none;">{{ $inquiry->email }}</a>
                        </div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">Phone / WhatsApp</label>
                        <div style="font-size: 16px; font-weight: 600;">
                            @if($inquiry->phone)
                                <a href="tel:{{ $inquiry->phone }}" style="color: var(--text-main); text-decoration: none;">{{ $inquiry->phone }}</a>
                            @else
                                <span style="color: var(--gray);">Not provided</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">Interested Property</label>
                        <div style="font-size: 16px; font-weight: 600;">
                            @if($inquiry->property)
                                <a href="{{ route('admin.properties.show', $inquiry->property->id) }}" style="color: var(--primary); text-decoration: none;">
                                    {{ $inquiry->property->name }}
                                </a>
                                <span style="font-size: 12px; color: var(--gray);">({{ $inquiry->property->city }})</span>
                            @else
                                <span style="color: var(--gray);">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 5px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">Date Received</label>
                        <div style="font-size: 15px; font-weight: 600; color: var(--text-main);">
                            {{ $inquiry->created_at->format('F d, Y \a\t h:i A') }}
                        </div>
                    </div>
                </div>

                <div
                    style="background: var(--bg-dark); padding: 25px; border-radius: 16px; border: 1px solid var(--border); margin-bottom: 35px;">
                    <label
                        style="display: block; font-size: 11px; color: var(--gray); margin-bottom: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em; border-bottom: 1px solid var(--border); padding-bottom: 8px;">Inquiry Message</label>
                    <div style="font-size: 15px; line-height: 1.8; color: var(--text-main); white-space: pre-line;">
                        {{ $inquiry->message ?: 'No message provided.' }}
                    </div>
                </div>

                <div style="display: flex; gap: 20px; align-items: center; border-top: 1px solid var(--border); padding-top: 25px;">
                    <form action="{{ route('admin.inquiries.update_status', $inquiry->id) }}" method="POST"
                        style="flex: 1; display: flex; align-items: center; gap: 15px;">
                        @csrf
                        @method('PUT')
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Update Status</label>
                            <select name="status" class="admin-input" style="height: 42px;">
                                <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>Mark as New</option>
                                <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>Mark as Contacted</option>
                                <option value="in_progress" {{ $inquiry->status == 'in_progress' ? 'selected' : '' }}>Mark as In Progress</option>
                                <option value="resolved" {{ $inquiry->status == 'resolved' ? 'selected' : '' }}>Mark as Resolved</option>
                                <option value="closed" {{ $inquiry->status == 'closed' ? 'selected' : '' }}>Mark as Closed</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-top: 25px;">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
