@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')
@section('header', 'Newsletter Subscribers')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Subscribers List</h3>
            <span class="badge badge-primary">{{ $subscribers->total() }} Total</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Subscribed Date</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscribers as $subscriber)
                        <tr>
                            <td>{{ $subscriber->email }}</td>
                            <td>{{ $subscriber->created_at->format('M d, Y h:i A') }}</td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.newsletter.destroy', $subscriber->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.25);">
                                        <i data-lucide="trash-2" style="width: 16px;"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($subscribers->isEmpty())
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 40px; color: var(--gray);">No subscribers found.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if($subscribers->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>
@endsection
