<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pdfFilename }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --primary: #D4A017;
            --dark: #0A0E17;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --border: #E2E8F0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F8FAFC;
            color: var(--text-dark);
            padding: 30px 20px;
            display: flex;
            justify-content: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .report-wrapper {
            width: 100%;
            max-width: 980px;
        }

        .actions-bar {
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-action {
            padding: 9px 18px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-back {
            background: #FFFFFF;
            border: 1px solid var(--border);
            color: var(--text-dark);
        }

        .btn-download-pdf {
            background: #0A0E17;
            border: 1px solid #1E293B;
            color: #FFFFFF;
        }

        .btn-download-csv {
            background: #FFFBEB;
            border: 1px solid var(--primary);
            color: #92400E;
        }

        .btn-print {
            background: linear-gradient(135deg, #F4C430 0%, #D4A017 100%);
            border: none;
            color: #0A0E17;
        }

        .report-sheet {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #F1F5F9;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .logo-title {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.04em;
        }

        .logo-title span {
            color: var(--primary);
        }

        .kpi-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }

        .kpi-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 14px 18px;
        }

        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-val {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            margin-bottom: 25px;
        }

        .report-table th {
            background: #0A0E17;
            color: #FFFFFF;
            text-align: left;
            padding: 10px 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
        }

        .report-table td {
            padding: 12px;
            border-bottom: 1px solid #F1F5F9;
            color: var(--text-dark);
        }

        .report-table tr:nth-child(even) td {
            background: #FAFAFA;
        }

        .report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 18px;
            font-size: 11px;
            color: var(--text-muted);
        }

        @media print {
            body { background: #FFF; padding: 0; }
            .actions-bar { display: none !important; }
            .report-sheet { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="report-wrapper">
        <div class="actions-bar">
            <a href="{{ route('admin.sales.index') }}" class="btn-action btn-back">
                <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Back to Sales</span>
            </a>
            <div class="btn-group">
                <a href="{{ route('admin.reports.sales.export', ['ids' => request('ids'), 'format' => 'csv']) }}" class="btn-action btn-download-csv">
                    <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
                    <span>Download CSV</span>
                </a>
                <button type="button" onclick="downloadPdf()" class="btn-action btn-download-pdf">
                    <i data-lucide="download" style="width: 15px; height: 15px;"></i>
                    <span>Download PDF</span>
                </button>
                <button type="button" onclick="window.print()" class="btn-action btn-print">
                    <i data-lucide="printer" style="width: 15px; height: 15px;"></i>
                    <span>Print Report</span>
                </button>
            </div>
        </div>

        <div class="report-sheet" id="reportContent">
            <div class="report-header">
                <div>
                    <div class="logo-title">RENT<span>-BRO</span></div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; margin-top: 2px;">
                        Property Sales &amp; Revenue Transactions Report
                    </div>
                </div>
                <div style="text-align: right; font-size: 12px; color: var(--text-muted);">
                    <div><strong>Generated:</strong> {{ date('d M, Y H:i') }}</div>
                    <div><strong>Total Sales:</strong> {{ $sales->count() }} Transactions</div>
                </div>
            </div>

            <!-- Summary KPI Strip -->
            @php
                $totalVolume = (float) $sales->sum('final_sale_price');
                $totalPaid = (float) $sales->sum(function($s) {
                    $p = (float) $s->payments->where('status', 'Received')->sum('amount');
                    return $p > 0 ? $p : (float) ($s->payment?->amount ?? 0);
                });
                $totalBalance = max(0.0, $totalVolume - $totalPaid);
            @endphp
            <div class="kpi-strip">
                <div class="kpi-box">
                    <div class="kpi-label">Sales Count</div>
                    <div class="kpi-val">{{ $sales->count() }}</div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Total Sale Volume</div>
                    <div class="kpi-val" style="color: #D4A017; font-size: 16px;">
                        PKR {{ number_format($totalVolume) }}
                    </div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Collected Inflow</div>
                    <div class="kpi-val" style="color: #166534; font-size: 16px;">
                        PKR {{ number_format($totalPaid) }}
                    </div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Outstanding Balance</div>
                    <div class="kpi-val" style="color: {{ $totalBalance > 0 ? '#DC2626' : '#166534' }}; font-size: 16px;">
                        PKR {{ number_format($totalBalance) }}
                    </div>
                </div>
            </div>

            <!-- Table -->
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Sale Ref</th>
                        <th>Estate / Property</th>
                        <th>Buyer Particulars</th>
                        <th style="text-align: right;">Sale Price</th>
                        <th style="text-align: right;">Paid</th>
                        <th style="text-align: right;">Balance</th>
                        <th>Sale Date</th>
                        <th>Officer</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        @php
                            $paid = (float) $sale->payments->where('status', 'Received')->sum('amount');
                            if ($paid === 0.0 && $sale->payment) {
                                $paid = (float) $sale->payment->amount;
                            }
                            $balance = max(0.0, (float) $sale->final_sale_price - $paid);
                        @endphp
                        <tr>
                            <td><strong style="font-family: monospace;">#SALE-{{ sprintf('%04d', $sale->id) }}</strong></td>
                            <td>
                                <strong>{{ $sale->property->name ?? 'Real Estate Property' }}</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $sale->property->city ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <strong>{{ $sale->buyer_name }}</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $sale->buyer_phone ?: $sale->buyer_email }}</div>
                            </td>
                            <td style="text-align: right; font-weight: 700;">PKR {{ number_format($sale->final_sale_price) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #166534;">PKR {{ number_format($paid) }}</td>
                            <td style="text-align: right; font-weight: 700; color: {{ $balance > 0 ? '#DC2626' : '#166534' }};">
                                PKR {{ number_format($balance) }}
                            </td>
                            <td>{{ $sale->sale_date ? $sale->sale_date->format('d M, Y') : '-' }}</td>
                            <td>{{ $sale->manager->name ?? 'Self-Managed' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">No sales records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="report-footer">
                <div>RentBro Real Estate Systems &bull; Confidential Sales Ledger</div>
                <div>Page 1 of 1</div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function downloadPdf() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin:       [8, 8, 8, 8],
                filename:     '{{ $pdfFilename }}',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, letterRendering: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' },
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
            };

            const btn = document.querySelector('.btn-download-pdf');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = 'Generating PDF...';

            html2pdf().set(opt).from(element).save().then(function() {
                btn.innerHTML = originalHtml;
                lucide.createIcons();
            }).catch(function(err) {
                console.error(err);
                btn.innerHTML = originalHtml;
                window.print();
            });
        }
    </script>
</body>
</html>
