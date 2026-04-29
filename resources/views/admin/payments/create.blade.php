@extends('layouts.admin')

@section('title', 'Record Payment')
@section('header', 'Record Manual Payment')

@section('content')
    <div class="admin-card" style="max-width: 800px;">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Payment Details</h3>
            <a href="{{ route('admin.payments.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Back to
                History</a>
        </div>

        <form action="{{ route('admin.payments.store') }}" method="POST" style="padding: 24px;">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Select Active Lease</label>
                <select name="lease_id" class="admin-input" required>
                    <option value="">Choose Lease...</option>
                    @foreach($leases as $lease)
                        <option value="{{ $lease->id }}">
                            {{ $lease->tenant->user->name }} - {{ $lease->unit->property->name }} (Unit:
                            {{ $lease->unit->unit_number }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Amount (₹)</label>
                    <input type="number" name="amount" class="admin-input" required placeholder="e.g. 15000">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Payment Date</label>
                    <input type="date" name="payment_date" class="admin-input" required value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Payment Method</label>
                    <select name="method" class="admin-input" required>
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="online">Online Payment</option>
                        <option value="check">Check</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" class="admin-input" required>
                        <option value="paid">Paid / Confirmed</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Transaction Reference
                    (Optional)</label>
                <input type="text" name="transaction_id" class="admin-input" placeholder="e.g. TXN12345678">
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">Record Payment</button>
            </div>
        </form>
    </div>
@endsection
