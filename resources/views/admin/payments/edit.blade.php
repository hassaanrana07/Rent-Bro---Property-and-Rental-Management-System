@extends('layouts.admin')

@section('title', 'Edit Payment')
@section('header', 'Update Payment Record')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Edit Transaction</h3>
            <a href="{{ route('admin.payments.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to
                List</a>
        </div>

        <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Lease Association</label>
                <select name="lease_id" class="admin-input" required>
                    @foreach($leases as $lease)
                        <option value="{{ $lease->id }}" {{ $payment->lease_id == $lease->id ? 'selected' : '' }}>
                            {{ $lease->tenant->user->name }} - {{ $lease->unit->property->name }} (Unit:
                            {{ $lease->unit->unit_number }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Amount (₹)</label>
                    <input type="number" name="amount" class="admin-input" required value="{{ $payment->amount }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Payment Date</label>
                    <input type="date" name="payment_date" class="admin-input" required
                        value="{{ $payment->payment_date }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Payment Method</label>
                    <select name="method" class="admin-input" required>
                        <option value="cash" {{ $payment->method == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bank_transfer" {{ $payment->method == 'bank_transfer' ? 'selected' : '' }}>Bank
                            Transfer</option>
                        <option value="online" {{ $payment->method == 'online' ? 'selected' : '' }}>Online Payment</option>
                        <option value="check" {{ $payment->method == 'check' ? 'selected' : '' }}>Check</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" class="admin-input" required>
                        <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid / Confirmed</option>
                        <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Transaction Reference</label>
                <input type="text" name="transaction_id" class="admin-input" value="{{ $payment->transaction_id }}">
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Update Payment Record</button>
            </div>
        </form>
    </div>
@endsection
