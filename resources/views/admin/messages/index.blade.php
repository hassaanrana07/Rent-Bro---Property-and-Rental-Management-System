@extends('layouts.admin')

@section('title', 'Messages')
@section('header', 'Contact Messages')

@section('content')
    <div class="admin-card">
        <div style="padding: 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Inbox</h3>
            <span class="badge badge-primary">{{ $messages->total() }} Total</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                        <tr style="{{ $message->status == 'new' ? 'background: #fcfcfc; font-weight: 600;' : '' }}">
                            <td>
                                <div>{{ $message->name }}</div>
                                <div style="font-size: 12px; color: var(--gray); font-weight: normal;">{{ $message->email }}</div>
                            </td>
                            <td>{{ Str::limit($message->subject ?? 'No Subject', 40) }}</td>
                            <td>
                                <span class="badge badge-{{ $message->status == 'new' ? 'danger' : ($message->status == 'read' ? 'warning' : 'success') }}">
                                    {{ ucfirst($message->status) }}
                                </span>
                            </td>
                            <td>{{ $message->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                    <a href="{{ route('admin.messages.show', $message->id) }}" class="btn-action">
                                        <i data-lucide="eye" style="width: 16px;"></i>
                                    </a>
                                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="color: #e63946; background: #ffe5e5;">
                                            <i data-lucide="trash-2" style="width: 16px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($messages->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--gray);">No messages found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
