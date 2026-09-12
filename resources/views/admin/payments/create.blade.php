@extends('layouts.admin')

@section('title', 'Record Payment')
@section('header', 'Record Real Estate Transaction')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.payments.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Payments</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Record Capital Inflow / Receipt</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">Issue an official payment entry against a verified estate</p>
        </div>

        <form action="{{ route('admin.payments.store') }}" method="POST" style="padding: 30px;">
            @csrf

            <!-- Property & Receiving Officer -->
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Attached Real Estate Property *</label>
                    <select name="property_id" required class="admin-input">
                        <option value="">Select Property</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ (old('property_id', $selectedPropertyId ?? '') == $prop->id) ? 'selected' : '' }}>
                                {{ $prop->name }} ({{ $prop->city }}) — {{ $prop->formatted_price }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Payment Received By (Team Officer)</label>
                    <select name="received_by" class="admin-input">
                        <option value="">Select Team Member</option>
                        @foreach($teamMembers as $tm)
                            <option value="{{ $tm->id }}" {{ old('received_by') == $tm->id ? 'selected' : '' }}>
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
                        <option value="sale" {{ old('type', (request('sale_id') ? 'sale' : '')) == 'sale' ? 'selected' : '' }}>Property Sale Settlement</option>
                        <option value="rent" {{ old('type') == 'rent' ? 'selected' : '' }}>Rent Collection</option>
                        <option value="lease" {{ old('type') == 'lease' ? 'selected' : '' }}>Long-term Lease Payment</option>
                        <option value="token" {{ old('type') == 'token' ? 'selected' : '' }}>Token / Booking Advance</option>
                        <option value="security_deposit" {{ old('type') == 'security_deposit' ? 'selected' : '' }}>Security Deposit</option>
                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other Inflow</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Linked Sale Deal (Optional)</label>
                    <select name="sale_id" class="admin-input">
                        <option value="">No Linked Sale Deal (General Inflow)</option>
                        @foreach($sales as $s)
                            <option value="{{ $s->id }}" {{ (old('sale_id', $selectedSaleId ?? '') == $s->id) ? 'selected' : '' }}>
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
                    <input type="text" name="payer_name" required class="admin-input" placeholder="e.g. Hammad Qureshi" value="{{ old('payer_name') }}">
                </div>
                <div>
                    <label class="form-label">Amount (PKR) *</label>
                    <input type="number" step="0.01" name="amount" required class="admin-input" placeholder="e.g. 250000" value="{{ old('amount') }}">
                </div>
            </div>

            <!-- Date, Method, Status -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Payment Date *</label>
                    <input type="date" name="payment_date" required class="admin-input" value="{{ old('payment_date', date('Y-m-d')) }}">
                </div>
                <div>
                    <label class="form-label">Payment Method *</label>
                    <select name="method" required class="admin-input">
                        <option value="Cash" {{ old('method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Bank Transfer" {{ old('method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="Online Gateway" {{ old('method') == 'Online Gateway' ? 'selected' : '' }}>Online Gateway</option>
                        <option value="Cheque" {{ old('method') == 'Cheque' ? 'selected' : '' }}>Cheque / Pay Order</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Transaction Status *</label>
                    <select name="status" required class="admin-input">
                        <option value="received" {{ in_array(strtolower(old('status', 'received')), ['received', 'paid']) ? 'selected' : '' }}>Received / Cleared</option>
                        <option value="pending" {{ strtolower(old('status')) == 'pending' ? 'selected' : '' }}>Pending Clearance</option>
                        <option value="failed" {{ strtolower(old('status')) == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ strtolower(old('status')) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- Transaction Reference & Notes -->
            <div style="margin-bottom: 22px;">
                <label class="form-label">Transaction / Bank Reference No (Optional)</label>
                <input type="text" name="transaction_id" class="admin-input" placeholder="Leave empty to auto-generate official RCPT-XXXXX" value="{{ old('transaction_id') }}">
            </div>

            <div style="margin-bottom: 30px;">
                <label class="form-label">Payment Notes / Description</label>
                <textarea name="notes" rows="3" class="admin-input" placeholder="e.g. Advance monthly rent for October 2026, security deposit tranche...">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-weight: 700;">
                Log Transaction &amp; Generate Receipt
            </button>
        </form>
    </div>
@endsection
