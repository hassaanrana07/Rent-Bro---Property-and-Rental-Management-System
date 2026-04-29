@extends('layouts.admin')

@section('title', 'View Message')
@section('header', 'View Message')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.messages.index') }}"
            style="display: flex; align-items: center; text-decoration: none; color: var(--gray); font-size: 14px;">
            <i data-lucide="arrow-left" style="width: 16px; margin-right: 5px;"></i> Back to Inbox
        </a>
    </div>

    <div class="admin-card">
        <div style="padding: 30px; border-bottom: 1px solid var(--border);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <h2 style="margin: 0 0 10px 0;">{{ $message->subject ?? 'No Subject' }}</h2>
                    <div style="display: flex; align-items: center; gap: 15px; color: var(--gray);">
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="user" style="width: 16px;"></i> {{ $message->name }}
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="mail" style="width: 16px;"></i> {{ $message->email }}
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="calendar" style="width: 16px;"></i>
                            {{ $message->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.messages.update', $message->id) }}" method="POST"
                    style="display: flex; align-items: center; gap: 10px;">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()"
                        style="padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
                        <option value="new" {{ $message->status == 'new' ? 'selected' : '' }}>New</option>
                        <option value="read" {{ $message->status == 'read' ? 'selected' : '' }}>Read</option>
                        <option value="replied" {{ $message->status == 'replied' ? 'selected' : '' }}>Replied</option>
                    </select>
                </form>
            </div>
        </div>

        <div style="padding: 30px; min-height: 200px;">
            <p style="white-space: pre-wrap; line-height: 1.6; color: var(--dark);">{{ $message->message }}</p>
        </div>

        <div
            style="padding: 20px; background: #f9f9f9; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px;">
            <a href="mailto:{{ $message->email }}" class="btn btn-primary" style="text-decoration: none;">
                <i data-lucide="reply" style="width: 16px;"></i> Reply via Email
            </a>
            <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST"
                onsubmit="return confirm('Delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline"
                    style="color: #e63946; border-color: #ffe5e5; background: #ffe5e5;">
                    <i data-lucide="trash-2" style="width: 16px;"></i> Delete
                </button>
            </form>
        </div>
    </div>
@endsection
