<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pdfFilename }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- html2pdf.js for Client-Side Native PDF Generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --primary: #D4A017;
            --primary-dark: #B8860B;
            --dark: #0A0E17;
            --text-dark: #0F172A;
            --text-secondary: #334155;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --border-light: #F1F5F9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #F1F5F9;
            color: var(--text-dark);
            padding: 30px 15px;
            display: flex;
            justify-content: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .receipt-container {
            width: 100%;
            max-width: 820px;
        }

        .actions-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-action-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-back {
            background: #FFFFFF;
            border: 1px solid var(--border);
            color: var(--text-dark);
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 18px;
            cursor: pointer;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.15s ease;
        }

        .btn-back:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }

        .btn-download {
            background: #0F172A;
            color: #FFFFFF;
            font-weight: 700;
            border: 1px solid #1E293B;
            border-radius: 10px;
            padding: 9px 20px;
            cursor: pointer;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.2);
            transition: all 0.15s ease;
        }

        .btn-download:hover {
            background: #1E293B;
        }

        .btn-print {
            background: linear-gradient(135deg, #F4C430 0%, #D4A017 100%);
            color: #0A0E17;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 9px 22px;
            cursor: pointer;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(212, 160, 23, 0.25);
            transition: all 0.15s ease;
        }

        .btn-print:hover {
            opacity: 0.95;
            box-shadow: 0 6px 16px rgba(212, 160, 23, 0.35);
        }

        /* Printable Document Card */
        .receipt-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--border);
            padding: 44px 48px;
            position: relative;
            box-sizing: border-box;
        }

        /* Official Gold Top Edge Accent */
        .receipt-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #D4A017, #F4C430, #D4A017);
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--border-light);
            padding-bottom: 24px;
            margin-bottom: 28px;
        }

        .brand-area {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo-icon {
            width: 42px;
            height: 42px;
            background: #0F172A;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F4C430;
        }

        .brand-text-wrap .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: #0F172A;
            line-height: 1.1;
        }

        .brand-text-wrap .brand-name span {
            color: #D4A017;
        }

        .brand-text-wrap .brand-sub {
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 600;
            margin-top: 3px;
        }

        .receipt-meta {
            text-align: right;
        }

        .receipt-doc-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 23px;
            font-weight: 700;
            color: #0F172A;
            letter-spacing: 0.02em;
        }

        .receipt-ref-code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13.5px;
            font-weight: 700;
            color: #B8860B;
            margin-top: 3px;
        }

        .receipt-timestamp {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* 4-Quadrant Information Grid */
        .dossier-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 28px;
        }

        .dossier-card {
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
        }

        .dossier-card h4 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #475569;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 6px;
        }

        .dossier-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 12.5px;
            line-height: 1.6;
            margin-bottom: 4px;
        }

        .dossier-row:last-child {
            margin-bottom: 0;
        }

        .dossier-lbl {
            color: var(--text-muted);
            font-weight: 500;
        }

        .dossier-val {
            color: var(--text-dark);
            font-weight: 600;
            text-align: right;
            max-width: 60%;
            word-break: break-word;
        }

        .badge-status-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-status-success {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #86EFAC;
        }

        .badge-status-pending {
            background: #FEF3C7;
            color: #B45309;
            border: 1px solid #FDE68A;
        }

        /* Financial Ledger Table */
        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .ledger-table th {
            background: #0F172A;
            color: #FFFFFF;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 12px 16px;
            text-align: left;
        }

        .ledger-table th:last-child {
            text-align: right;
        }

        .ledger-table td {
            padding: 14px 16px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-dark);
        }

        .ledger-table tr:last-child td {
            border-bottom: none;
        }

        .ledger-table td:last-child {
            text-align: right;
            font-weight: 700;
        }

        /* Summary Settlement Box */
        .settlement-summary-box {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 28px;
        }

        .settlement-card {
            width: 340px;
            background: #FEFCE8;
            border: 1.5px solid #FDE047;
            border-radius: 12px;
            padding: 16px 20px;
        }

        .settlement-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .settlement-item .lbl {
            color: #713F12;
            font-weight: 600;
        }

        .settlement-item .val {
            color: #713F12;
            font-weight: 700;
        }

        .settlement-item.highlight-total {
            border-top: 1px dashed #CA8A04;
            padding-top: 10px;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .settlement-item.highlight-total .lbl {
            font-size: 13px;
            font-weight: 800;
            color: #854D0E;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .settlement-item.highlight-total .val {
            font-size: 20px;
            font-weight: 800;
            color: #713F12;
        }

        /* Remarks Box */
        .remarks-box {
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 28px;
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .remarks-box strong {
            color: var(--text-dark);
            font-size: 12px;
            display: block;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Signatures */
        .signatures-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px dashed var(--border);
        }

        .sig-column {
            width: 240px;
            text-align: center;
        }

        .sig-rule {
            height: 1px;
            background: #94A3B8;
            margin-bottom: 8px;
        }

        .sig-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .sig-role {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .sig-stamp {
            font-size: 10.5px;
            color: #15803D;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin-top: 3px;
            text-transform: uppercase;
        }

        /* Document Footer */
        .receipt-footer {
            margin-top: 32px;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            border-top: 1px solid var(--border-light);
            padding-top: 16px;
            line-height: 1.6;
        }

        .receipt-footer strong {
            color: var(--text-dark);
        }

        /* Print Media Styles for standard A4 */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            body {
                background: #FFFFFF !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .actions-bar {
                display: none !important;
            }

            .receipt-container {
                max-width: 100% !important;
                width: 100% !important;
            }

            .receipt-card {
                border: none !important;
                box-shadow: none !important;
                padding: 10px !important;
                border-radius: 0 !important;
            }

            .receipt-card::before {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <!-- Top Toolbar (Hidden on Print & PDF Export) -->
        <div class="actions-bar">
            <a href="{{ route('admin.payments.index') }}" class="btn-back">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                <span>Back to Payment History</span>
            </a>

            <div class="btn-action-group">
                <a href="{{ route('admin.payments.receipt', ['payment' => $payment->id, 'format' => 'csv']) }}" class="btn-back" style="color: #92400E; border-color: var(--primary); background: #FFFBEB;">
                    <i data-lucide="file-spreadsheet" style="width: 16px; height: 16px; color: var(--primary);"></i>
                    <span>Download CSV</span>
                </a>
                <button type="button" onclick="downloadPdf()" id="btnDownload" class="btn-download">
                    <i data-lucide="download" style="width: 16px; height: 16px;"></i>
                    <span>Download PDF</span>
                </button>
                <button type="button" onclick="window.print()" class="btn-print">
                    <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                    <span>Print Official Receipt</span>
                </button>
            </div>
        </div>

        <!-- Official Printable Document -->
        <div class="receipt-card" id="receiptDocument">
            
            <!-- Document Header -->
            <div class="receipt-header">
                <div class="brand-area">
                    <div class="brand-logo-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 24px; height: 24px;">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-linecap="round" stroke-linejoin="round"/>
                            <polyline points="9 22 9 12 15 12 15 22" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="brand-text-wrap">
                        <div class="brand-name">RENT<span>BRO</span></div>
                        <div class="brand-sub">Luxury Estates &amp; Property Management</div>
                    </div>
                </div>

                <div class="receipt-meta">
                    <div class="receipt-doc-title">
                        {{ $sale ? 'OFFICIAL PROPERTY SALE RECEIPT' : 'OFFICIAL PAYMENT RECEIPT' }}
                    </div>
                    <div class="receipt-ref-code">{{ $receiptNumber }}</div>
                    <div class="receipt-timestamp">
                        Issued: {{ \Carbon\Carbon::now()->format('d M, Y \a\t h:i A') }}
                    </div>
                </div>
            </div>

            <!-- 4-Quadrant Information Dossier -->
            <div class="dossier-grid">
                <!-- Quadrant 1: Property Asset -->
                <div class="dossier-card">
                    <h4>
                        <i data-lucide="building-2" style="width: 13px; height: 13px; color: var(--primary);"></i>
                        <span>Property Asset Information</span>
                    </h4>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Property Name:</span>
                        <span class="dossier-val">{{ $property->name ?? 'Real Estate Asset' }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Asset Reference:</span>
                        <span class="dossier-val" style="font-family: monospace;">#PROP-{{ sprintf('%05d', $property->id ?? $payment->property_id ?? 0) }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Location / Address:</span>
                        <span class="dossier-val">{{ $property->address ?? 'Verified Portfolio Location' }}{{ $property && $property->locality ? ', ' . $property->locality : '' }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">City &amp; Jurisdiction:</span>
                        <span class="dossier-val">{{ $property->city ?? 'Pakistan' }}</span>
                    </div>
                    @if($property && $property->category)
                        <div class="dossier-row">
                            <span class="dossier-lbl">Category &amp; Scale:</span>
                            <span class="dossier-val">{{ $property->category }} &bull; {{ $property->area ? $property->area . ' ' . $property->area_unit : ($property->property_type ?? 'Residential') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Quadrant 2: Buyer / Payer Dossier -->
                <div class="dossier-card">
                    <h4>
                        <i data-lucide="user-check" style="width: 13px; height: 13px; color: var(--primary);"></i>
                        <span>Buyer &amp; Client Record</span>
                    </h4>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Full Legal Name:</span>
                        <span class="dossier-val" style="font-weight: 700;">{{ $buyerName }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Client Status:</span>
                        <span class="dossier-val" style="color: #15803D;">Verified Buyer / Resident</span>
                    </div>
                    @if($buyerEmail)
                        <div class="dossier-row">
                            <span class="dossier-lbl">Email Address:</span>
                            <span class="dossier-val">{{ $buyerEmail }}</span>
                        </div>
                    @endif
                    @if($buyerPhone)
                        <div class="dossier-row">
                            <span class="dossier-lbl">Phone Number:</span>
                            <span class="dossier-val">{{ $buyerPhone }}</span>
                        </div>
                    @endif
                    <div class="dossier-row">
                        <span class="dossier-lbl">Registry Record:</span>
                        <span class="dossier-val" style="font-size: 11.5px; color: var(--text-muted);">Confidential &amp; Verified</span>
                    </div>
                </div>

                <!-- Quadrant 3: Facilitating Manager / Office -->
                <div class="dossier-card">
                    <h4>
                        <i data-lucide="shield" style="width: 13px; height: 13px; color: var(--primary);"></i>
                        <span>Facilitating Officer / Broker</span>
                    </h4>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Closing Officer:</span>
                        <span class="dossier-val">{{ $manager->name ?? 'Executive Portfolio Officer' }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Designation:</span>
                        <span class="dossier-val">{{ $manager->role->name ?? 'Portfolio Executive' }}</span>
                    </div>
                    @if($manager && $manager->email)
                        <div class="dossier-row">
                            <span class="dossier-lbl">Officer Email:</span>
                            <span class="dossier-val">{{ $manager->email }}</span>
                        </div>
                    @endif
                    <div class="dossier-row">
                        <span class="dossier-lbl">Operating Office:</span>
                        <span class="dossier-val">Blue Area, Islamabad, Pakistan</span>
                    </div>
                </div>

                <!-- Quadrant 4: Transaction & Clearance Details -->
                <div class="dossier-card">
                    <h4>
                        <i data-lucide="credit-card" style="width: 13px; height: 13px; color: var(--primary);"></i>
                        <span>Transaction &amp; Clearance Details</span>
                    </h4>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Payment Method:</span>
                        <span class="dossier-val">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Transaction Reference:</span>
                        <span class="dossier-val" style="font-family: monospace; font-size: 12px;">{{ $payment->transaction_id ?: 'N/A' }}</span>
                    </div>
                    <div class="dossier-row">
                        <span class="dossier-lbl">Payment Date:</span>
                        <span class="dossier-val">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d F, Y') }}</span>
                    </div>
                    @if($sale && $sale->sale_date)
                        <div class="dossier-row">
                            <span class="dossier-lbl">Sale Agreement Date:</span>
                            <span class="dossier-val">{{ \Carbon\Carbon::parse($sale->sale_date)->format('d F, Y') }}</span>
                        </div>
                    @endif
                    <div class="dossier-row">
                        <span class="dossier-lbl">Clearance Status:</span>
                        <span class="dossier-val">
                            @php
                                $statusLower = strtolower($payment->status);
                                $isSuccess = in_array($statusLower, ['received', 'paid', 'completed']);
                            @endphp
                            <span class="badge-status-pill {{ $isSuccess ? 'badge-status-success' : 'badge-status-pending' }}">
                                {{ $isSuccess ? 'Received / Cleared' : ucfirst($payment->status) }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Financial Ledger Table -->
            <table class="ledger-table">
                <thead>
                    <tr>
                        <th style="width: 42%;">Description &amp; Transaction Details</th>
                        <th style="text-align: right; width: 20%;">Agreed Price</th>
                        <th style="text-align: right; width: 20%;">Amount Paid</th>
                        <th style="text-align: right; width: 18%;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>
                                {{ $sale ? 'Real Estate Property Sale &amp; Title Settlement' : 'Rental Inflow / Property Transaction Settlement' }}
                            </strong>
                            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">
                                Asset: {{ $property->name ?? 'Real Estate Property' }} ({{ $property->city ?? 'Pakistan' }})
                            </div>
                        </td>
                        <td style="text-align: right;">
                            PKR {{ number_format($saleAmount, 2) }}
                        </td>
                        <td style="text-align: right; color: #15803D;">
                            PKR {{ number_format($amountPaid, 2) }}
                        </td>
                        <td style="text-align: right; color: {{ $remainingBalance > 0 ? '#B45309' : '#15803D' }};">
                            PKR {{ number_format($remainingBalance, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Financial Summary Box -->
            <div class="settlement-summary-box">
                <div class="settlement-card">
                    <div class="settlement-item">
                        <span class="lbl">Total Agreed Price:</span>
                        <span class="val">PKR {{ number_format($saleAmount, 2) }}</span>
                    </div>
                    @if(isset($previousPayments) && $previousPayments > 0)
                        <div class="settlement-item">
                            <span class="lbl">Previous Payments:</span>
                            <span class="val">PKR {{ number_format($previousPayments, 2) }}</span>
                        </div>
                    @endif
                    <div class="settlement-item">
                        <span class="lbl">Amount Paid:</span>
                        <span class="val" style="color: #15803D;">PKR {{ number_format($amountPaid, 2) }}</span>
                    </div>
                    @if(isset($totalPaidToDate) && ($previousPayments ?? 0) > 0)
                        <div class="settlement-item">
                            <span class="lbl">Total Paid to Date:</span>
                            <span class="val" style="color: #15803D; font-weight: 700;">PKR {{ number_format($totalPaidToDate, 2) }}</span>
                        </div>
                    @endif
                    <div class="settlement-item">
                        <span class="lbl">Remaining Balance:</span>
                        <span class="val" style="color: {{ $remainingBalance > 0 ? '#B45309' : '#15803D' }};">
                            PKR {{ number_format($remainingBalance, 2) }}
                            @if($remainingBalance <= 0)
                                <span style="font-size: 11px; font-weight: 600;">(Settled)</span>
                            @endif
                        </span>
                    </div>
                    <div class="settlement-item highlight-total">
                        <span class="lbl">Amount Cleared:</span>
                        <span class="val">PKR {{ number_format($amountPaid, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Notes & Remarks (Rendered only if actual notes exist) -->
            @php
                $remarks = trim(($payment->notes ? $payment->notes . ' ' : '') . ($sale && $sale->notes ? $sale->notes : ''));
            @endphp
            @if(!empty($remarks))
                <div class="remarks-box">
                    <strong>Transaction Remarks &amp; Notes:</strong>
                    {{ $remarks }}
                </div>
            @endif

            <!-- Signatures & Official Certification -->
            <div class="signatures-grid">
                <div class="sig-column">
                    <div class="sig-rule"></div>
                    <div class="sig-name">{{ $buyerName }}</div>
                    <div class="sig-role">Resident / Acquiring Client</div>
                </div>

                <div class="sig-column">
                    <div class="sig-rule"></div>
                    <div class="sig-name">{{ $manager->name ?? 'Portfolio Management Officer' }}</div>
                    <div class="sig-role">Authorized RentBro Executive</div>
                    <div class="sig-stamp">[OFFICIALLY AUDITED &amp; CLEARED]</div>
                </div>
            </div>

            <!-- Document Compliance Footer -->
            <div class="receipt-footer">
                This document serves as an authentic electronic receipt generated directly from the <strong>RentBro Property &amp; Rental Management System</strong>.
                All transaction details are cryptographically logged in financial audit ledgers.<br>
                For questions regarding this receipt, contact <strong>legal@rentbro.com</strong> or call <strong>+92 (51) 889-LUXE</strong>.
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }

            // Auto-trigger PDF download if requested via ?download=1
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('download') === '1') {
                setTimeout(downloadPdf, 600);
            }
        });

        function downloadPdf() {
            const btn = document.getElementById('btnDownload');
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;">Generating PDF...</span>';
                btn.disabled = true;
            }

            const element = document.getElementById('receiptDocument');
            const filename = @json($pdfFilename);

            const opt = {
                margin:       [8, 8, 8, 8],
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, letterRendering: true, logging: false },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            if (window.html2pdf) {
                html2pdf().set(opt).from(element).save().then(() => {
                    if (btn) {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                        if (window.lucide) lucide.createIcons();
                    }
                }).catch((err) => {
                    console.error('PDF generation error:', err);
                    if (btn) {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                        if (window.lucide) lucide.createIcons();
                    }
                    window.print();
                });
            } else {
                window.print();
                if (btn) {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            }
        }
    </script>
</body>
</html>
