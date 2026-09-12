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

    <!-- html2pdf.js -->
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
            max-width: 840px;
        }

        .actions-bar {
            margin-bottom: 24px;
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
            flex-wrap: wrap;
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

        .btn-download-pdf {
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

        .btn-download-pdf:hover {
            background: #1E293B;
        }

        .btn-download-csv {
            background: #FFFFFF;
            border: 1px solid var(--primary);
            color: #92400E;
            font-weight: 700;
            border-radius: 10px;
            padding: 9px 18px;
            cursor: pointer;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-download-csv:hover {
            background: #FEF3C7;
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
            padding: 40px 44px;
            position: relative;
            box-sizing: border-box;
            margin-bottom: 30px;
            page-break-after: always;
            break-after: page;
        }

        .receipt-card:last-child {
            margin-bottom: 0;
            page-break-after: auto;
            break-after: auto;
        }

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
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .brand-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo-icon {
            width: 44px;
            height: 44px;
            background: #0A0E17;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F4C430;
            border: 1px solid rgba(244, 196, 48, 0.3);
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: #0A0E17;
        }

        .brand-title span {
            color: var(--primary);
        }

        .receipt-badge {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #D4A017;
            font-weight: 800;
            margin-top: 2px;
        }

        .receipt-meta {
            text-align: right;
        }

        .receipt-id-badge {
            display: inline-block;
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            padding: 5px 12px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }

        .grid-4-dossier {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .dossier-box {
            background: #F8FAFC;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 14px 16px;
        }

        .dossier-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .dossier-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.4;
        }

        .dossier-sub {
            font-size: 11px;
            color: var(--text-secondary);
            margin-top: 3px;
        }

        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .ledger-table th {
            background: #0A0E17;
            color: #F8FAFC;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 10px 14px;
            text-align: left;
        }

        .ledger-table td {
            padding: 12px 14px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-dark);
        }

        .ledger-table tr:last-child td {
            border-bottom: none;
        }

        .signatures-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px dashed var(--border);
        }

        .sig-line {
            border-bottom: 1.5px solid #0F172A;
            height: 35px;
            margin-bottom: 6px;
        }

        .sig-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .actions-bar {
                display: none !important;
            }
            .receipt-card {
                box-shadow: none;
                border: 1px solid #CBD5E1;
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Actions Header Bar -->
        <div class="actions-bar">
            <div>
                <a href="{{ route('admin.payments.index') }}" class="btn-back">
                    <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                    <span>Back to Payment History</span>
                </a>
            </div>
            <div class="btn-action-group">
                <a href="{{ route('admin.payments.bulk-receipts', ['ids' => request('ids'), 'format' => 'csv']) }}" class="btn-download-csv">
                    <i data-lucide="file-spreadsheet" style="width: 16px; height: 16px;"></i>
                    <span>Download CSV</span>
                </a>
                <button type="button" onclick="downloadBulkPdf()" class="btn-download-pdf">
                    <i data-lucide="download" style="width: 16px; height: 16px;"></i>
                    <span>Download Combined PDF</span>
                </button>
                <button type="button" onclick="window.print()" class="btn-print">
                    <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                    <span>Print All</span>
                </button>
            </div>
        </div>

        <!-- Printable Document Area -->
        <div id="receiptsPrintArea">
            @forelse($receiptData as $item)
                <div class="receipt-card">
                    <!-- Receipt Header -->
                    <div class="receipt-header">
                        <div class="brand-area">
                            <div class="brand-logo-icon">
                                <i data-lucide="shield-check" style="width: 24px; height: 24px;"></i>
                            </div>
                            <div>
                                <div class="brand-title">RENT<span>-BRO</span></div>
                                <div class="receipt-badge">Official Financial Settlement Receipt</div>
                            </div>
                        </div>
                        <div class="receipt-meta">
                            <div class="receipt-id-badge">{{ $item['receiptNumber'] }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">
                                Issue Date: {{ $item['payment']->payment_date ? date('d M, Y', strtotime((string) $item['payment']->payment_date)) : date('d M, Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- 4-Box Dossier Grid -->
                    <div class="grid-4-dossier">
                        <!-- 1. Property Dossier -->
                        <div class="dossier-box">
                            <div class="dossier-label">Real Estate Asset</div>
                            <div class="dossier-value">{{ $item['property']->name ?? 'Real Estate Property' }}</div>
                            <div class="dossier-sub">{{ $item['property']->city ?? 'Pakistan' }} &bull; {{ $item['property']->category ?? 'Asset' }}</div>
                        </div>

                        <!-- 2. Buyer / Payer -->
                        <div class="dossier-box">
                            <div class="dossier-label">Client / Buyer</div>
                            <div class="dossier-value">{{ $item['buyerName'] }}</div>
                            <div class="dossier-sub">{{ $item['buyerPhone'] ?: ($item['buyerEmail'] ?: 'Verified Party') }}</div>
                        </div>

                        <!-- 3. Officer -->
                        <div class="dossier-box">
                            <div class="dossier-label">Officer In Charge</div>
                            <div class="dossier-value">{{ $item['manager']->name ?? 'Corporate Accounts' }}</div>
                            <div class="dossier-sub">Executive Desk</div>
                        </div>

                        <!-- 4. Transaction Mode -->
                        <div class="dossier-box">
                            <div class="dossier-label">Payment Details</div>
                            <div class="dossier-value" style="color: #059669;">{{ $item['payment']->status }}</div>
                            <div class="dossier-sub">{{ $item['payment']->method }}</div>
                        </div>
                    </div>

                    <!-- Financial Ledger Table -->
                    <table class="ledger-table">
                        <thead>
                            <tr>
                                <th>Description / Particulars</th>
                                <th>Reference</th>
                                <th style="text-align: right;">Total Price</th>
                                <th style="text-align: right;">Amount Settled</th>
                                <th style="text-align: right;">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>Property Acquisition / Settlement</strong>
                                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                                        {{ $item['property']->name ?? 'Real Estate Asset' }} ({{ $item['property']->locality ?? 'Prime Location' }})
                                    </div>
                                </td>
                                <td><code style="font-size: 12px;">{{ $item['receiptNumber'] }}</code></td>
                                <td style="text-align: right; font-weight: 600;">PKR {{ number_format($item['saleAmount'], 2) }}</td>
                                <td style="text-align: right; font-weight: 800; color: #059669;">PKR {{ number_format($item['amountPaid'], 2) }}</td>
                                <td style="text-align: right; font-weight: 700; color: {{ $item['remainingBalance'] > 0 ? '#DC2626' : '#059669' }};">
                                    PKR {{ number_format($item['remainingBalance'], 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    @if(!empty($item['payment']->notes))
                        <div style="background: #F8FAFC; border: 1px solid var(--border-light); border-radius: 8px; padding: 10px 14px; font-size: 12px; color: var(--text-secondary); margin-bottom: 20px;">
                            <strong style="color: var(--text-dark);">Settlement Notes:</strong> {{ $item['payment']->notes }}
                        </div>
                    @endif

                    <!-- Signatures Block -->
                    <div class="signatures-grid">
                        <div>
                            <div class="sig-line"></div>
                            <div class="sig-label">Authorized Signatory (RentBro Management)</div>
                        </div>
                        <div>
                            <div class="sig-line"></div>
                            <div class="sig-label">Client / Buyer Acknowledgement</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="receipt-card" style="text-align: center; padding: 60px 20px;">
                    <i data-lucide="receipt" style="width: 48px; height: 48px; color: var(--text-muted); margin-bottom: 12px;"></i>
                    <h3 style="font-size: 18px; margin-bottom: 8px;">No Receipts Selected</h3>
                    <p style="color: var(--text-muted); font-size: 14px;">Please select at least one transaction from Payment History to generate combined receipts.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        lucide.createIcons();

        function downloadBulkPdf() {
            const element = document.getElementById('receiptsPrintArea');
            const opt = {
                margin:       [8, 8, 8, 8],
                filename:     '{{ $pdfFilename }}',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, letterRendering: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
            };

            const btn = document.querySelector('.btn-download-pdf');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = 'Generating PDF...';
            btn.style.opacity = '0.7';

            html2pdf().set(opt).from(element).save().then(function() {
                btn.innerHTML = originalHtml;
                btn.style.opacity = '1';
                lucide.createIcons();
            }).catch(function(err) {
                console.error(err);
                btn.innerHTML = originalHtml;
                btn.style.opacity = '1';
                window.print();
            });
        }
    </script>
</body>
</html>
