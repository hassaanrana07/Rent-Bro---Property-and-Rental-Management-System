@extends('layouts.admin')

@section('title', 'Payments')
@section('header', 'Payment History & Receipts')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Transaction &amp; Revenue Ledgers</h3>
                <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Verified receipts, tenancy payments, and sales disbursements</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <!-- Bulk Receipts Dropdown -->
                <div style="position: relative; display: inline-block;">
                    <button type="button" class="btn" id="bulkReceiptDropdownBtn" onclick="toggleBulkReceiptMenu()" style="background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #22c55e; padding: 10px 16px; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px; border-radius: 10px; cursor: pointer;">
                        <i data-lucide="receipt" style="width: 16px; height: 16px;"></i>
                        <span>Bulk Receipts</span>
                        <span id="selectedPaymentCountBadge" style="display: none; background: #22c55e; color: #000; padding: 2px 7px; border-radius: 999px; font-size: 11px; font-weight: 800;">0</span>
                        <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                    </button>
                    <div id="bulkReceiptMenu" style="display: none; position: absolute; right: 0; top: 105%; background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); z-index: 100; min-width: 200px; overflow: hidden;">
                        <a href="javascript:void(0)" onclick="downloadBulkReceipts('pdf')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600; border-bottom: 1px solid var(--border);">
                            <i data-lucide="file-text" style="width: 15px; height: 15px; color: var(--primary);"></i>
                            <span>Combined PDF Receipts</span>
                        </a>
                        <a href="javascript:void(0)" onclick="downloadBulkReceipts('csv')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: #22c55e;"></i>
                            <span>Receipts CSV Export</span>
                        </a>
                    </div>
                </div>

                <!-- Ledger Report Dropdown -->
                <div style="position: relative; display: inline-block;">
                    <button type="button" class="btn" id="paymentReportDropdownBtn" onclick="togglePaymentReportMenu()" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 16px; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px; border-radius: 10px; cursor: pointer;">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Ledger Report</span>
                        <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                    </button>
                    <div id="paymentReportMenu" style="display: none; position: absolute; right: 0; top: 105%; background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); z-index: 100; min-width: 190px; overflow: hidden;">
                        <a href="javascript:void(0)" onclick="downloadPaymentLedger('pdf')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600; border-bottom: 1px solid var(--border);">
                            <i data-lucide="file-text" style="width: 15px; height: 15px; color: var(--primary);"></i>
                            <span>PDF Ledger Report</span>
                        </a>
                        <a href="javascript:void(0)" onclick="downloadPaymentLedger('csv')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: #22c55e;"></i>
                            <span>CSV Ledger</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.payments.create') }}" class="btn btn-primary" style="padding: 10px 20px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Record New Payment</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 36px; text-align: center;">
                            <input type="checkbox" id="selectAllPayments" onchange="toggleAllPayments(this)" title="Select All" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                        </th>
                        <th>Receipt / Ref #</th>
                        <th>Associated Property</th>
                        <th>Payer Name</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Received By</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        @php
                            $propName = $payment->property->name ?? ($payment->lease->unit->property->name ?? 'Direct Payment');
                            $payer = $payment->payer_name ?: ($payment->lease->tenant->user->name ?? 'Client');
                            $receiverName = $payment->receiver->name ?? 'Management Officer';
                        @endphp
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" class="payment-checkbox" value="{{ $payment->id }}" onchange="updateSelectedPayments()" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td>
                                <div style="font-family: monospace; font-weight: 700; color: var(--primary); font-size: 12.5px;">
                                    {{ $payment->transaction_id ?: 'RCPT-'.$payment->id }}
                                </div>
                                @if($payment->sale_id)
                                    <span class="badge badge-success" style="font-size: 10px; margin-top: 3px; display: inline-block;">Property Sale</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--text-primary);">{{ $propName }}</div>
                                @if($payment->property)
                                    <div style="font-size: 11.5px; color: var(--text-muted);">{{ $payment->property->city }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--text-primary);">{{ $payer }}</div>
                            </td>
                            <td>
                                <span style="font-weight: 700; color: var(--primary); font-size: 14px;">
                                    {{ $payment->formatted_amount }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-primary);">{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info" style="font-size: 11px;">
                                    {{ ucfirst(str_replace('_', ' ', $payment->method)) }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; color: var(--text-primary);">{{ $receiverName }}</span>
                            </td>
                            <td>
                                @php
                                    $st = strtolower($payment->status);
                                    $badgeClass = ($st === 'received' || $st === 'paid') ? 'success' : ($st === 'pending' ? 'warning' : 'danger');
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}" style="font-size: 11px; text-transform: capitalize;">
                                    {{ ($st === 'paid' || $st === 'received') ? 'Received' : ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    <!-- Download Receipt CSV Button -->
                                    <a href="{{ route('admin.payments.receipt', $payment->id) }}?format=csv" class="btn-action" title="Download Receipt CSV" style="color: #3b82f6; background: rgba(59,130,246,0.1);">
                                        <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <!-- Print Official Receipt Button -->
                                    <a href="{{ route('admin.payments.receipt', $payment->id) }}" class="btn-action" title="View & Print Official Receipt" target="_blank" style="color: #22c55e; background: rgba(34,197,94,0.1);">
                                        <i data-lucide="receipt" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn-action" title="Edit Record">
                                        <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST"
                                        onsubmit="return confirm('Delete this payment transaction?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="background: rgba(239,68,68,0.1); color: #ef4444; border: none; cursor: pointer;" title="Delete Record">
                                            <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                No payments recorded yet. <a href="{{ route('admin.payments.create') }}" style="color: var(--primary);">Record the first transaction</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $payments->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    <script>
        function toggleBulkReceiptMenu() {
            const menu = document.getElementById('bulkReceiptMenu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        function togglePaymentReportMenu() {
            const menu = document.getElementById('paymentReportMenu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        document.addEventListener('click', function(e) {
            const bBtn = document.getElementById('bulkReceiptDropdownBtn');
            const bMenu = document.getElementById('bulkReceiptMenu');
            if (bBtn && bMenu && !bBtn.contains(e.target) && !bMenu.contains(e.target)) {
                bMenu.style.display = 'none';
            }

            const pBtn = document.getElementById('paymentReportDropdownBtn');
            const pMenu = document.getElementById('paymentReportMenu');
            if (pBtn && pMenu && !pBtn.contains(e.target) && !pMenu.contains(e.target)) {
                pMenu.style.display = 'none';
            }
        });

        function toggleAllPayments(master) {
            const checkboxes = document.querySelectorAll('.payment-checkbox');
            checkboxes.forEach(cb => cb.checked = master.checked);
            updateSelectedPayments();
        }

        function updateSelectedPayments() {
            const checked = document.querySelectorAll('.payment-checkbox:checked');
            const badge = document.getElementById('selectedPaymentCountBadge');
            if (badge) {
                if (checked.length > 0) {
                    badge.textContent = checked.length;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function downloadBulkReceipts(format) {
            const checked = Array.from(document.querySelectorAll('.payment-checkbox:checked')).map(cb => cb.value);
            let url = "{{ route('admin.payments.bulk-receipts') }}?format=" + encodeURIComponent(format);

            if (checked.length > 0) {
                url += "&ids=" + encodeURIComponent(checked.join(','));
            }

            if (format === 'pdf') {
                window.open(url, '_blank');
            } else {
                window.location.href = url;
            }

            const menu = document.getElementById('bulkReceiptMenu');
            if (menu) menu.style.display = 'none';
        }

        function downloadPaymentLedger(format) {
            const checked = Array.from(document.querySelectorAll('.payment-checkbox:checked')).map(cb => cb.value);
            let url = "{{ route('admin.reports.payments.export') }}?format=" + encodeURIComponent(format);

            if (checked.length > 0) {
                url += "&ids=" + encodeURIComponent(checked.join(','));
            }

            if (format === 'pdf') {
                window.open(url, '_blank');
            } else {
                window.location.href = url;
            }

            const menu = document.getElementById('paymentReportMenu');
            if (menu) menu.style.display = 'none';
        }
    </script>
@endsection
