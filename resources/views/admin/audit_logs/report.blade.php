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
        .report-table { width: 100%; border-collapse: collapse; font-size: 11.5px; margin-bottom: 25px; }
        .report-table th { background: #0A0E17; color: #FFFFFF; text-align: left; padding: 9px 10px; font-weight: 700; text-transform: uppercase; font-size: 10px; }
        .report-table td { padding: 10px; border-bottom: 1px solid #F1F5F9; }
        .report-table tr:nth-child(even) td { background: #FAFAFA; }
        .report-footer { display: flex; justify-content: space-between; border-top: 1px solid #E2E8F0; padding-top: 18px; font-size: 11px; color: var(--text-muted); }
        @media print { body { background: #FFF; padding: 0; } .actions-bar { display: none !important; } .report-sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="report-wrapper">
        <div class="actions-bar">
            <a href="{{ route('admin.audit-logs.index') }}" class="btn-action btn-back">
                <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Back to Audit Logs</span>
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
                        System Security &amp; Administrative Audit Report
                    </div>
                </div>
                <div style="text-align: right; font-size: 12px; color: var(--text-muted);">
                    <div><strong>Generated:</strong> {{ date('d M, Y H:i') }}</div>
                    <div><strong>Records:</strong> {{ $logs->count() }} Entries</div>
                </div>
            </div>

            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 130px;">Timestamp</th>
                        <th style="width: 100px;">Action</th>
                        <th style="width: 80px;">Module</th>
                        <th>Activity Description</th>
                        <th style="width: 130px;">Officer / Actor</th>
                        <th style="width: 95px;">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            <td><strong>{{ ucwords(str_replace('_', ' ', $log->action)) }}</strong></td>
                            <td>{{ $log->entity_type ?: 'System' }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->admin_name ?: 'System' }}</td>
                            <td><code>{{ $log->ip_address ?: '127.0.0.1' }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 25px; color: var(--text-muted);">No audit entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="report-footer">
                <div>RentBro Real Estate Systems &bull; Permanent Immutable Audit Record</div>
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
