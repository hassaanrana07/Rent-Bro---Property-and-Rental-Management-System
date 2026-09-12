<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pdfFilename }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        :root { --primary: #D4A017; --dark: #0A0E17; --text-dark: #0F172A; --text-muted: #64748B; --border: #E2E8F0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F8FAFC; color: var(--text-dark); padding: 30px 20px; display: flex; justify-content: center; }
        .report-wrapper { width: 100%; max-width: 980px; }
        .actions-bar { margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .btn-action { padding: 9px 18px; border-radius: 9px; font-weight: 700; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
        .btn-back { background: #FFFFFF; border: 1px solid var(--border); color: var(--text-dark); }
        .btn-download-pdf { background: #0A0E17; border: 1px solid #1E293B; color: #FFFFFF; }
        .btn-print { background: linear-gradient(135deg, #F4C430 0%, #D4A017 100%); border: none; color: #0A0E17; }
        .report-sheet { background: #FFFFFF; border-radius: 14px; border: 1px solid var(--border); padding: 40px; }
        .report-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #F1F5F9; padding-bottom: 20px; margin-bottom: 25px; }
        .logo-title { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; }
        .logo-title span { color: var(--primary); }
        .kpi-strip { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-bottom: 28px; }
        .kpi-box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 14px; }
        .kpi-label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px; }
        .kpi-val { font-size: 16px; font-weight: 800; color: var(--text-dark); }
        .report-table { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 25px; }
        .report-table th { background: #0A0E17; color: #FFFFFF; text-align: left; padding: 10px 12px; font-weight: 700; text-transform: uppercase; font-size: 10.5px; }
        .report-table td { padding: 11px 12px; border-bottom: 1px solid #F1F5F9; }
        .report-table tr:nth-child(even) td { background: #FAFAFA; }
        .report-footer { display: flex; justify-content: space-between; border-top: 1px solid #E2E8F0; padding-top: 18px; font-size: 11px; color: var(--text-muted); }
        @media print { body { background: #FFF; padding: 0; } .actions-bar { display: none !important; } .report-sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="report-wrapper">
        <div class="actions-bar">
            <a href="{{ route('admin.reports.sales-revenue') }}" class="btn-action btn-back">
                <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Back to Revenue Analysis</span>
            </a>
            <div style="display: flex; gap: 10px;">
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
                        Sale Revenue Analysis &amp; Portfolio Financial Summary
                    </div>
                </div>
                <div style="text-align: right; font-size: 12px; color: var(--text-muted);">
                    <div><strong>Generated:</strong> {{ date('d M, Y H:i') }}</div>
                    <div><strong>Total Sales:</strong> {{ $totalSalesCount }} Transactions</div>
                </div>
            </div>

            <div class="kpi-strip">
                <div class="kpi-box">
                    <div class="kpi-label">Sales Count</div>
                    <div class="kpi-val">{{ $totalSalesCount }}</div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Completed</div>
                    <div class="kpi-val" style="color: #166534;">{{ $completedSalesCount }}</div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Total Volume</div>
                    <div class="kpi-val" style="color: var(--primary);">PKR {{ number_format($totalSaleRevenue) }}</div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Collected</div>
                    <div class="kpi-val" style="color: #166534;">PKR {{ number_format($totalAmountCollected) }}</div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-label">Outstanding</div>
                    <div class="kpi-val" style="color: {{ $totalOutstandingAmount > 0 ? '#DC2626' : '#166534' }};">
                        PKR {{ number_format($totalOutstandingAmount) }}
                    </div>
                </div>
            </div>

            <table class="report-table">
                <thead>
                    <tr>
                        <th>Property Asset</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th style="text-align: center;">Deals</th>
                        <th style="text-align: right;">Total Sale Revenue</th>
                        <th style="text-align: right;">Collected</th>
                        <th style="text-align: right;">Outstanding</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($propertyRevenue as $item)
                        <tr>
                            <td><strong>{{ $item['property_name'] }}</strong></td>
                            <td>{{ $item['city'] }}</td>
                            <td>{{ $item['category'] }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ $item['sales_count'] }}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">PKR {{ number_format($item['total_revenue']) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #166534;">PKR {{ number_format($item['collected']) }}</td>
                            <td style="text-align: right; font-weight: 700; color: {{ $item['outstanding'] > 0 ? '#DC2626' : '#166534' }};">
                                PKR {{ number_format($item['outstanding']) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 25px; color: var(--text-muted);">No data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="report-footer">
                <div>RentBro Real Estate Systems &bull; Confidential Executive Analysis</div>
                <div>Page 1 of 1</div>
            </div>
        </div>
    </div>
    <script>
        lucide.createIcons();
        function downloadPdf() {
            const element = document.getElementById('reportContent');
            const opt = {
                margin: [8, 8, 8, 8],
                filename: '{{ $pdfFilename }}',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
