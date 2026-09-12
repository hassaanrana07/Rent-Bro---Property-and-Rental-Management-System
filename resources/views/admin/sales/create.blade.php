@extends('layouts.admin')

@section('title', 'Record Property Sale')
@section('header', 'Record Property Sale')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.sales.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Sales Registry</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 860px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Record Executed Property Sale</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">
                Finalize real-estate transaction, store agreed price vs asking price, and update property state to Sold.
            </p>
        </div>

        @if($errors->any())
            <div style="margin: 24px 30px 0 30px; padding: 16px 20px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; font-size: 13.5px;">
                <div style="font-weight: 700; margin-bottom: 6px;">Please correct the errors below:</div>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.sales.store') }}" method="POST" enctype="multipart/form-data" style="padding: 30px;">
            @csrf

            <!-- Section 1: Property Selection -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">1. Property Selection</h4>
                
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Property to Sell *</label>
                        <select name="property_id" id="propertySelect" required class="admin-input">
                            <option value="">-- Choose Property --</option>
                            @foreach($properties as $prop)
                                @php
                                    $isSold = strtolower($prop->status) === 'sold';
                                    $isSelected = old('property_id', $selectedPropertyId) == $prop->id;
                                @endphp
                                <option value="{{ $prop->id }}"
                                    data-price="{{ (float)$prop->price }}"
                                    data-formatted-price="{{ $prop->formatted_price }}"
                                    data-manager="{{ $prop->manager_id }}"
                                    data-status="{{ $prop->status }}"
                                    {{ $isSelected ? 'selected' : '' }}
                                    {{ $isSold ? 'disabled' : '' }}>
                                    {{ $prop->name }} ({{ $prop->city }}) — {{ $prop->formatted_price }} [{{ ucfirst($prop->status) }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Managing Agent / Officer</label>
                        <select name="manager_id" id="managerSelect" class="admin-input">
                            <option value="">Property Assigned Manager</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }} ({{ $manager->role->name ?? 'Executive' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Live Property Specs Banner -->
                <div id="propertyPreviewCard" style="display: none; margin-top: 14px; padding: 14px 18px; border-radius: 10px; background: rgba(244, 196, 48, 0.07); border: 1px solid rgba(244, 196, 48, 0.25);">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span style="font-size: 12px; color: var(--text-muted);">Original Listed Price:</span>
                            <strong id="previewOriginalPrice" style="font-size: 15px; color: var(--text-primary); margin-left: 8px;">—</strong>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: var(--text-muted);">Current Status:</span>
                            <span id="previewStatus" class="badge badge-success" style="margin-left: 8px; font-size: 11px;">Available</span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); margin-bottom: 28px;"></div>

            <!-- Section 2: Pricing & Transaction Details -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">2. Financial Terms</h4>
                
                <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Final Agreed Sale Price (PKR) *</label>
                        <input type="number" step="0.01" min="0" name="final_sale_price" id="finalSalePriceInput" required class="admin-input" placeholder="e.g. 18500000" value="{{ old('final_sale_price') }}">
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">
                            The original listed price will remain preserved in audit logs.
                        </span>
                    </div>

                    <div>
                        <label class="form-label">Sale Date *</label>
                        <input type="date" name="sale_date" required class="admin-input" value="{{ old('sale_date', date('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); margin-bottom: 28px;"></div>

            <!-- Section 3: Payment & Settlement Information -->
            <div style="margin-bottom: 28px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0;">3. Payment &amp; Settlement (Logged to Payment History)</h4>
                    <span class="badge badge-success" style="font-size: 11px;">Automatic Ledger Integration</span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Amount Paid (PKR) *</label>
                        <input type="number" step="0.01" min="0" name="payment_amount" id="paymentAmountInput" class="admin-input" placeholder="e.g. 18500000" value="{{ old('payment_amount') }}">
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">
                            Amount received towards this sale. Defaults to full agreed sale price.
                        </span>
                    </div>

                    <div>
                        <label class="form-label">Payment Method *</label>
                        <select name="payment_method" class="admin-input">
                            <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer / Wire</option>
                            <option value="Raast Instant / Online Gateway" {{ old('payment_method') == 'Raast Instant / Online Gateway' ? 'selected' : '' }}>Raast Instant / Online Gateway</option>
                            <option value="Cheque" {{ old('payment_method') == 'Cheque' ? 'selected' : '' }}>Banker's Cheque</option>
                            <option value="Pay Order" {{ old('payment_method') == 'Pay Order' ? 'selected' : '' }}>Pay Order / Demand Draft</option>
                            <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash Deposit</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Payment Status *</label>
                        <select name="payment_status" class="admin-input">
                            <option value="Received" {{ old('payment_status') == 'Received' ? 'selected' : '' }}>Received (Cleared)</option>
                            <option value="Paid" {{ old('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Pending" {{ old('payment_status') == 'Pending' ? 'selected' : '' }}>Pending Clearance</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Payment Date *</label>
                        <input type="date" name="payment_date" id="paymentDateInput" class="admin-input" value="{{ old('payment_date', date('Y-m-d')) }}">
                    </div>

                    <div>
                        <label class="form-label">Transaction / Receipt Reference #</label>
                        <input type="text" name="transaction_id" class="admin-input" placeholder="e.g. TXN-2026-001 (Optional)" value="{{ old('transaction_id') }}">
                        <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Leave empty to auto-generate unique receipt #</span>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); margin-bottom: 28px;"></div>

            <!-- Section 4: Buyer Details (Strictly Private to Admin) -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">4. Buyer Information (Private Admin Record)</h4>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Buyer Full Name *</label>
                        <input type="text" name="buyer_name" required class="admin-input" placeholder="e.g. Tariq Mehmood" value="{{ old('buyer_name') }}">
                    </div>

                    <div>
                        <label class="form-label">Buyer Phone Number *</label>
                        <input type="text" name="buyer_phone" required class="admin-input" placeholder="e.g. +92 300 1234567" value="{{ old('buyer_phone') }}">
                    </div>
                </div>

                <div>
                    <label class="form-label">Buyer Email Address *</label>
                    <input type="email" name="buyer_email" required class="admin-input" placeholder="e.g. tariq@gmail.com" value="{{ old('buyer_email') }}">
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); margin-bottom: 28px;"></div>

            <!-- Section 5: Notes -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">5. Contract Remarks / Legal Notes</h4>
                <div>
                    <textarea name="notes" rows="3" class="admin-input" style="resize: vertical;" placeholder="Include transaction reference, registry token number, payment schedule or legal remarks...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); margin-bottom: 28px;"></div>

            <!-- Section 6: Optional Supporting Legal Document (PDF) -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">6. Supporting Contract / Agreement Document (Optional)</h4>
                <div style="background: rgba(255,255,255,0.015); border: 1px dashed var(--border); border-radius: 12px; padding: 20px;">
                    <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                        <i data-lucide="file-up" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Upload Executed Sale Agreement (PDF Only, max 10MB)</span>
                    </label>
                    <input type="file" name="document" accept="application/pdf" class="admin-input" style="padding: 10px; margin-top: 8px;">
                    <span style="font-size: 12px; color: var(--text-muted); margin-top: 6px; display: block;">
                        Optional. Attach the signed deed, legal deed, NOC, or sales contract in PDF format for permanent archiving and download.
                    </span>
                </div>
            </div>

            <!-- System Notice -->
            <div style="margin-bottom: 28px; padding: 16px; border-radius: 10px; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); display: flex; gap: 14px; align-items: flex-start;">
                <i data-lucide="shield-check" style="width: 22px; height: 22px; color: #3b82f6; flex-shrink: 0; margin-top: 2px;"></i>
                <div style="font-size: 12.5px; color: var(--text-secondary); line-height: 1.5;">
                    <strong style="color: var(--text-primary);">Audit Integrity:</strong> Recording this sale will update the property's status to <strong>Sold</strong>, remove it from active purchase listings on the public storefront, and preserve the complete transaction ledger. Buyer details are kept strictly private to administration.
                </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; align-items: center;">
                <a href="{{ route('admin.sales.index') }}" class="btn" style="background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 20px; font-weight: 600; text-decoration: none;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="padding: 11px 24px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="check-circle" style="width: 17px; height: 17px;"></i>
                    <span>Finalize Sale &amp; Mark as Sold</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('propertySelect');
            const previewCard = document.getElementById('propertyPreviewCard');
            const previewPrice = document.getElementById('previewOriginalPrice');
            const previewStatus = document.getElementById('previewStatus');
            const finalPriceInput = document.getElementById('finalSalePriceInput');
            const managerSelect = document.getElementById('managerSelect');

            function updatePreview() {
                const opt = select.options[select.selectedIndex];
                if (opt && opt.value) {
                    const price = opt.getAttribute('data-price');
                    const formatted = opt.getAttribute('data-formatted-price');
                    const status = opt.getAttribute('data-status');
                    const managerId = opt.getAttribute('data-manager');

                    previewCard.style.display = 'block';
                    previewPrice.textContent = formatted || ('PKR ' + Number(price).toLocaleString());
                    previewStatus.textContent = status ? status.toUpperCase() : 'AVAILABLE';

                    if (!finalPriceInput.value && price && Number(price) > 0) {
                        finalPriceInput.value = price;
                    }

                    const paymentAmountInput = document.getElementById('paymentAmountInput');
                    if (paymentAmountInput && !paymentAmountInput.value && finalPriceInput.value) {
                        paymentAmountInput.value = finalPriceInput.value;
                    }

                    if (managerId && managerSelect && !managerSelect.value) {
                        managerSelect.value = managerId;
                    }
                } else {
                    previewCard.style.display = 'none';
                }
            }

            const paymentAmountInput = document.getElementById('paymentAmountInput');
            finalPriceInput.addEventListener('input', function() {
                if (paymentAmountInput && (!paymentAmountInput.value || paymentAmountInput.dataset.autoFilled === 'true')) {
                    paymentAmountInput.value = this.value;
                    paymentAmountInput.dataset.autoFilled = 'true';
                }
            });

            if (paymentAmountInput) {
                paymentAmountInput.addEventListener('input', function() {
                    this.dataset.autoFilled = 'false';
                });
            }

            select.addEventListener('change', updatePreview);
            updatePreview();
        });
    </script>
@endsection
