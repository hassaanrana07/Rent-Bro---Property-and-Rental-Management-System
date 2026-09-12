@extends('layouts.admin')

@section('title', 'Sale Revenue Analysis')
@section('header', 'Sale Revenue Analysis & Settlement Ledger')

@section('content')
<div class="admin-card">
    <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Sale Revenue Analysis</h3>
            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Real-time revenue performance, collections, and receivables across portfolio sales</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('admin.sales.index') }}" class="btn" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 9px 16px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Sales Ledger</span>
            </a>
            <a href="{{ route('admin.reports.sales-revenue', ['format' => 'csv']) }}" class="btn" style="background: #FFFBEB; border: 1px solid var(--primary); color: #92400E; padding: 9px 16px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: var(--primary);"></i>
                <span>Download CSV</span>
            </a>
            <a href="{{ route('admin.reports.sales-revenue', ['format' => 'pdf']) }}" target="_blank" class="btn btn-primary" style="padding: 9px 18px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                <span>Download PDF Report</span>
            </a>
        </div>
    </div>

    <!-- 5 Clean KPI Cards Grid -->
    <div style="padding: 24px 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; border-bottom: 1px solid var(--border);">
        <div class="stat-card" style="margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div class="stat-label">TOTAL SALES</div>
                <div style="background: rgba(244, 196, 48, 0.15); border-radius: 8px; padding: 6px; color: var(--primary);">
                    <i data-lucide="badge-dollar-sign" style="width: 16px; height: 16px;"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalSalesCount }}</div>
            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Transactions Executed</div>
        </div>

        <div class="stat-card" style="margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div class="stat-label">COMPLETED DEALS</div>
                <div style="background: rgba(34, 197, 94, 0.15); border-radius: 8px; padding: 6px; color: #22c55e;">
                    <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #22c55e;">{{ $completedSalesCount }}</div>
            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Fully Settled</div>
        </div>

        <div class="stat-card" style="margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div class="stat-label">TOTAL SALE VOLUME</div>
                <div style="background: rgba(244, 196, 48, 0.15); border-radius: 8px; padding: 6px; color: var(--primary);">
                    <i data-lucide="wallet" style="width: 16px; height: 16px;"></i>
                </div>
            </div>
            <div class="stat-value" style="color: var(--primary); font-size: clamp(16px, 1.3vw, 20px);">
                PKR {{ number_format($totalSaleRevenue) }}
            </div>
            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Gross Contract Value</div>
        </div>

        <div class="stat-card" style="margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div class="stat-label">AMOUNT COLLECTED</div>
                <div style="background: rgba(34, 197, 94, 0.15); border-radius: 8px; padding: 6px; color: #22c55e;">
                    <i data-lucide="arrow-down-right" style="width: 16px; height: 16px;"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #22c55e; font-size: clamp(16px, 1.3vw, 20px);">
                PKR {{ number_format($totalAmountCollected) }}
            </div>
            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Cleared Cash Inflow</div>
        </div>

        <div class="stat-card" style="margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div class="stat-label">OUTSTANDING BALANCE</div>
                <div style="background: rgba(239, 68, 68, 0.15); border-radius: 8px; padding: 6px; color: #ef4444;">
                    <i data-lucide="clock" style="width: 16px; height: 16px;"></i>
                </div>
            </div>
            <div class="stat-value" style="color: {{ $totalOutstandingAmount > 0 ? '#ef4444' : '#22c55e' }}; font-size: clamp(16px, 1.3vw, 20px);">
                PKR {{ number_format($totalOutstandingAmount) }}
            </div>
            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Pending Receivables</div>
        </div>
    </div>

    <!-- Monthly Revenue Timeline (Clean Single Visualization) -->
    <div style="padding: 26px 30px; border-bottom: 1px solid var(--border);">
        <div style="margin-bottom: 16px;">
            <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary);">Revenue by Time Period</h4>
            <p style="margin: 2px 0 0 0; font-size: 12px; color: var(--text-muted);">Historical gross sale contract values grouped by month</p>
        </div>
        <div style="height: 240px; position: relative;">
            <canvas id="revenueTimelineChart"></canvas>
        </div>
    </div>

    <!-- Revenue by Property Table -->
    <div style="padding: 24px 30px 10px 30px;">
        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary);">Revenue by Property Distribution</h4>
        <p style="margin: 2px 0 0 0; font-size: 12px; color: var(--text-muted);">Aggregated financial metrics per real estate asset</p>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Property Name</th>
                    <th>Location / City</th>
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
                        <td>
                            <strong>{{ $item['property_name'] }}</strong>
                            <div style="font-size: 11px; color: var(--text-muted);">ID: #PRP-{{ sprintf('%04d', $item['property_id'] ?? 0) }}</div>
                        </td>
                        <td>{{ $item['city'] }}</td>
                        <td><span class="badge badge-info">{{ $item['category'] }}</span></td>
                        <td style="text-align: center; font-weight: 700;">{{ $item['sales_count'] }}</td>
                        <td style="text-align: right; font-weight: 700; color: var(--primary);">
                            PKR {{ number_format($item['total_revenue']) }}
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #22c55e;">
                            PKR {{ number_format($item['collected']) }}
                        </td>
                        <td style="text-align: right; font-weight: 700; color: {{ $item['outstanding'] > 0 ? '#ef4444' : '#22c55e' }};">
                            PKR {{ number_format($item['outstanding']) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">No sale revenue data recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueTimelineChart');
        if (!ctx) return;

        const timelineData = @json($monthlyTrend);
        const labels = timelineData.map(d => d.month_label);
        const values = timelineData.map(d => d.revenue);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['No Sales Recorded'],
                datasets: [{
                    label: 'Sale Volume (PKR)',
                    data: values.length ? values : [0],
                    backgroundColor: 'rgba(212, 160, 23, 0.75)',
                    borderColor: '#D4A017',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'PKR ' + Number(context.raw).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'PKR ' + (value >= 1000000 ? (value / 1000000).toFixed(1) + 'M' : value.toLocaleString());
                            }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
