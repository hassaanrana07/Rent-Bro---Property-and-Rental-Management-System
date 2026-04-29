@extends('layouts.admin')

@section('title', 'Payments')
@section('header', 'Payment History')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Transaction Records</h3>
            <a href="{{ route('admin.payments.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> Record Payment
            </a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Tenant</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>
                            <div style="font-family: monospace; font-weight: 600;">
                                {{ $payment->transaction_id ?: 'MANUAL-' . $payment->id }}</div>
                        </td>
                        <td>{{ $payment->lease->tenant->user->name ?? 'N/A' }}</td>
                        <td style="font-weight: 700;">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>
                        <td>
                            <span
                                class="badge badge-{{ $payment->status == 'paid' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn-action">
                                    <i data-lucide="edit-3" style="width: 14px;"></i>
                                </a>
                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this record?');">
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
                @if($payments->isEmpty())
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--gray);">No payments recorded yet.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($payments->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
@endsection
