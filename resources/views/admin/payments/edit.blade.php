@extends('layouts.admin')

@section('title', 'Edit Payment')
@section('header', 'Modify Payment Record: ' . ($payment->transaction_id ?: 'RCPT-'.$payment->id))

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.payments.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Payments</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Update Payment Transaction</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">Receipt Ref: {{ $payment->transaction_id }}</p>
        </div>

        <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST" style="padding: 30px;">
            @csrf
            @method('PUT')

            <!-- Property & Receiving Officer -->
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Attached Real Estate Property *</label>
                    <select name="property_id" required class="admin-input">
                        <option value="">Select Property</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ old('property_id', $payment->property_id) == $prop->id ? 'selected' : '' }}>
                                {{ $prop->name }} ({{ $prop->city }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Payment Received By (Team Officer)</label>
                    <select name="received_by" class="admin-input">
                        <option value="">Select Team Member</option>
                        @foreach($teamMembers as $tm)
                            <option value="{{ $tm->id }}" {{ old('received_by', $payment->received_by) == $tm->id ? 'selected' : '' }}>
                                {{ $tm->name }} ({{ $tm->role->name ?? 'Staff' }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Payment Category & Linked Sale Deal -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Payment Category *</label>
                    <select name="type" required class="admin-input">
                        <option value="sale" {{ old('type', $payment->type) == 'sale' ? 'selected' : '' }}>Property Sale Settlement</option>
                        <option value="rent" {{ old('type', $payment->type) == 'rent' ? 'selected' : '' }}>Rent Collection</option>
                        <option value="lease" {{ old('type', $payment->type) == 'lease' ? 'selected' : '' }}>Long-term Lease Payment</option>
                        <option value="token" {{ old('type', $payment->type) == 'token' ? 'selected' : '' }}>Token / Booking Advance</option>
                        <option value="security_deposit" {{ old('type', $payment->type) == 'security_deposit' ? 'selected' : '' }}>Security Deposit</option>
                        <option value="other" {{ old('type', $payment->type) == 'other' ? 'selected' : '' }}>Other Inflow</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Linked Sale Deal (Optional)</label>
                    <select name="sale_id" class="admin-input">
                        <option value="">No Linked Sale Deal (General Inflow)</option>
                        @foreach($sales as $s)
                            <option value="{{ $s->id }}" {{ old('sale_id', $payment->sale_id) == $s->id ? 'selected' : '' }}>
                                #SALE-{{ sprintf('%04d', $s->id) }} &bull; {{ $s->buyer_name }} &bull; {{ $s->property?->name ?? 'Property' }} (PKR {{ number_format($s->final_sale_price) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Payer & Amount -->
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Payer / Resident Name *</label>
                    <input type="text" name="payer_name" required class="admin-input" value="{{ old('payer_name', $payment->payer_name ?: ($payment->lease->tenant->user->name ?? 'Client')) }}">
                </div>
                <div>
                    <label class="form-label">Amount (PKR) *</label>
                    <input type="number" step="0.01" name="amount" required class="admin-input" value="{{ old('amount', $payment->amount) }}">
                </div>
            </div>

            <!-- Date, Method, Status -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Payment Date *</label>
                    <input type="date" name="payment_date" required class="admin-input" value="{{ old('payment_date', \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d')) }}">
                </div>
                <div>
                    <label class="form-label">Payment Method *</label>
                    <select name="method" required class="admin-input">
                        <option value="Cash" {{ old('method', $payment->method) == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Bank Transfer" {{ old('method', $payment->method) == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="Online Gateway" {{ old('method', $payment->method) == 'Online Gateway' ? 'selected' : '' }}>Online Gateway</option>
                        <option value="Cheque" {{ old('method', $payment->method) == 'Cheque' ? 'selected' : '' }}>Cheque / Pay Order</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Transaction Status *</label>
                    <select name="status" required class="admin-input">
                        <option value="received" {{ in_array(strtolower(old('status', $payment->status)), ['received', 'paid']) ? 'selected' : '' }}>Received / Cleared</option>
                        <option value="pending" {{ strtolower(old('status', $payment->status)) == 'pending' ? 'selected' : '' }}>Pending Clearance</option>
                        <option value="failed" {{ strtolower(old('status', $payment->status)) == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ strtolower(old('status', $payment->status)) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- Transaction Reference & Notes -->
            <div style="margin-bottom: 22px;">
                <label class="form-label">Transaction Reference / Receipt ID</label>
                <input type="text" name="transaction_id" class="admin-input" value="{{ old('transaction_id', $payment->transaction_id) }}">
            </div>

            <div style="margin-bottom: 30px;">
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="3" class="admin-input">{{ old('notes', $payment->notes) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-weight: 700;">
                Update Transaction
            </button>
        </form>
    </div>
@endsection
