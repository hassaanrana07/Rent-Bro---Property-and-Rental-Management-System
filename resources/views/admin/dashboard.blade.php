@extends('layouts.admin')

@section('title', 'Executive Portfolio Dashboard')
@section('header', 'Executive Portfolio & Analytics')

@section('content')
    <style>
        .stats-grid-6 {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 16px;
        }
        .stats-grid-8 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        @media (max-width: 1400px) {
            .stats-grid-6 { grid-template-columns: repeat(3, 1fr) !important; }
            .stats-grid-8 { grid-template-columns: repeat(2, 1fr) !important; }
        }
        @media (max-width: 768px) {
            .stats-grid-6, .stats-grid-8 { grid-template-columns: 1fr !important; }
        }
    </style>

    <!-- Dashboard Header Controls & Date Filters -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 25px;">
        <div>
            <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: var(--text-primary);">Executive Business Analytics</h2>
            <p style="font-size: 13px; color: var(--text-muted); margin: 4px 0 0 0;">Real-time property inventory, sales closings, rent collections, and net profit</p>
        </div>

        <!-- Period Filter Pills -->
        <div class="period-filter-bar">
            @php
                $periods = [
                    'today' => 'Today',
                    'this_week' => 'This Week',
                    'this_month' => 'This Month',
                    'this_quarter' => 'This Quarter',
                    'this_year' => 'This Year',
                    'all_time' => 'All Time'
                ];
                $activePeriod = request('period', 'all_time');
            @endphp
            @foreach($periods as $key => $label)
                <a href="{{ route('admin.dashboard', ['period' => $key]) }}"
                   class="period-filter-btn {{ $activePeriod == $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ROW 1: SECTION 1 — PROPERTY OVERVIEW (5 KPI CARDS)                        -->
    <!-- ========================================================================= -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="display: inline-block; width: 4px; height: 16px; background: var(--primary); border-radius: 2px;"></span>
                <h3 style="margin: 0; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted);">
                    Property Inventory Overview
                </h3>
            </div>
            <a href="{{ route('admin.properties.index') }}" style="font-size: 12px; color: var(--primary); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                <span>Manage Properties</span>
                <i data-lucide="arrow-right" style="width: 13px; height: 13px;"></i>
            </a>
        </div>

        <div class="stats-grid-6" style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px;">
            <!-- 1. Total Properties -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">TOTAL PROPERTIES</div>
                    <div style="background: rgba(244, 196, 48, 0.15); border-radius: 9px; padding: 7px; color: var(--primary);">
                        <i data-lucide="building-2" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $stats['total_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Active Portfolio Assets</div>
            </div>

            <!-- 2. Available Properties -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">AVAILABLE</div>
                    <div style="background: rgba(34, 197, 94, 0.15); border-radius: 9px; padding: 7px; color: #22c55e;">
                        <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #22c55e;">{{ $stats['available_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Ready For Sale / Rent / Lease</div>
            </div>

            <!-- 3. For Sale -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">FOR SALE</div>
                    <div style="background: rgba(245, 158, 11, 0.15); border-radius: 9px; padding: 7px; color: #f59e0b;">
                        <i data-lucide="tag" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #f59e0b;">{{ $stats['for_sale_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Listed For Acquisition</div>
            </div>

            <!-- 4. For Rent -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">FOR RENT</div>
                    <div style="background: rgba(56, 189, 248, 0.15); border-radius: 9px; padding: 7px; color: #38bdf8;">
                        <i data-lucide="home" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #38bdf8;">{{ $stats['for_rent_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Available For Tenancy</div>
            </div>

            <!-- 5. Under Lease -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">UNDER LEASE</div>
                    <div style="background: rgba(99, 102, 241, 0.15); border-radius: 9px; padding: 7px; color: #818cf8;">
                        <i data-lucide="file-text" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #818cf8;">{{ $stats['under_lease_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Active Contracted Leases</div>
            </div>

            <!-- 6. Sold Properties -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">COMPLETED SALES</div>
                    <div style="background: rgba(244, 196, 48, 0.15); border-radius: 9px; padding: 7px; color: var(--primary);">
                        <i data-lucide="badge-check" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: var(--primary);">{{ $stats['sold_properties'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Sold Portfolio Units</div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ROW 2: SECTION 2 — FINANCIAL & COMMERCIAL PERFORMANCE (8 KPI CARDS)       -->
    <!-- ========================================================================= -->
    <div style="margin-bottom: 30px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="display: inline-block; width: 4px; height: 16px; background: #22c55e; border-radius: 2px;"></span>
                <h3 style="margin: 0; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted);">
                    Financial &amp; Commercial Performance ({{ ucwords(str_replace('_', ' ', $period)) }})
                </h3>
            </div>
            <a href="{{ route('admin.payments.index') }}" style="font-size: 12px; color: #22c55e; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                <span>Payment History</span>
                <i data-lucide="arrow-right" style="width: 13px; height: 13px;"></i>
            </a>
        </div>

        <div class="stats-grid-8" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
            <!-- 1. Sales Revenue Received -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">SALES REVENUE (REALIZED)</div>
                    <div style="background: rgba(244, 196, 48, 0.15); border-radius: 9px; padding: 7px; color: var(--primary);">
                        <i data-lucide="badge-dollar-sign" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: var(--primary); font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_sales_revenue'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Actual Cash From Sales</div>
            </div>

            <!-- 2. Rent Collected -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">RENT COLLECTED</div>
                    <div style="background: rgba(34, 197, 94, 0.15); border-radius: 9px; padding: 7px; color: #22c55e;">
                        <i data-lucide="wallet" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #22c55e; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_rent_collected'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Rental Inflow</div>
            </div>

            <!-- 3. Lease Payments -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">LEASE PAYMENTS</div>
                    <div style="background: rgba(56, 189, 248, 0.15); border-radius: 9px; padding: 7px; color: #38bdf8;">
                        <i data-lucide="receipt" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #38bdf8; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_lease_payments'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Long-term Lease Receipts</div>
            </div>

            <!-- 4. Total Revenue -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">TOTAL REALIZED REVENUE</div>
                    <div style="background: rgba(244, 196, 48, 0.15); border-radius: 9px; padding: 7px; color: var(--primary);">
                        <i data-lucide="shield-check" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: var(--primary); font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_total_revenue'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Sales + Rent + Lease</div>
            </div>

            <!-- 5. Total Expenses -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">TOTAL EXPENSES</div>
                    <div style="background: rgba(244, 63, 94, 0.15); border-radius: 9px; padding: 7px; color: #fb7185;">
                        <i data-lucide="arrow-down-right" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #fb7185; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_total_expenses'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">
                    <a href="{{ route('admin.expenses.index') }}" style="color: var(--text-muted); text-decoration: underline;">Operating Overhead</a>
                </div>
            </div>

            <!-- 6. Net Profit -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">NET PROFIT / LOSS</div>
                    <div style="background: rgba(34, 197, 94, 0.15); border-radius: 9px; padding: 7px; color: #22c55e;">
                        <i data-lucide="trending-up" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: {{ $stats['net_profit'] >= 0 ? '#22c55e' : '#fb7185' }}; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_net_profit'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Revenue &minus; Expenses</div>
            </div>

            <!-- 7. Outstanding Sales Balance -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">OUTSTANDING SALES BALANCE</div>
                    <div style="background: rgba(239, 68, 68, 0.15); border-radius: 9px; padding: 7px; color: #ef4444;">
                        <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #ef4444; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_outstanding_sales_balance'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Unsettled Agreed Deals</div>
            </div>

            <!-- 8. Pending Payments -->
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <div class="stat-label">PENDING PAYMENTS</div>
                    <div style="background: rgba(245, 158, 11, 0.15); border-radius: 9px; padding: 7px; color: #f59e0b;">
                        <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #f59e0b; font-size: clamp(14px, 1.1vw, 18px);">{{ $stats['formatted_pending_payments'] }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">Awaiting Bank Clearance</div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ATTENTION REQUIRED: COMMERCIAL ACTION ITEMS (PENDING PAYMENTS & LEADS)    -->
    <!-- ========================================================================= -->
    @php
        $hasAlerts = (isset($alerts['pending_payments']) && $alerts['pending_payments']->count() > 0) || (isset($alerts['new_inquiries']) && $alerts['new_inquiries']->count() > 0);
    @endphp
    @if($hasAlerts)
        <div class="admin-card" style="padding: 20px 24px; margin-bottom: 28px; border-left: 4px solid var(--primary);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="background: rgba(244,196,48,0.15); color: var(--primary); border-radius: 8px; padding: 6px;">
                        <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                    </div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary);">Commercial Action Items &bull; Pending Clearing &amp; Leads</h3>
                </div>
                <span class="badge badge-warning" style="font-size: 11px;">Immediate Attention</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px;">
                @if(isset($alerts['pending_payments']))
                    @foreach($alerts['pending_payments'] as $payment)
                        <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 12px; padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 700; font-size: 13px; color: #f59e0b;">Pending Payment Clearance</div>
                                <div style="font-size: 12px; color: var(--text-primary); margin-top: 2px;">{{ $payment->payer_name }} &bull; {{ $payment->formatted_amount }}</div>
                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">{{ $payment->property->name ?? 'Direct Payment' }}</div>
                            </div>
                            <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn-action" style="font-size: 11px; padding: 6px 10px;">Review</a>
                        </div>
                    @endforeach
                @endif

                @if(isset($alerts['new_inquiries']))
                    @foreach($alerts['new_inquiries'] as $inq)
                        <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 12px; padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 700; font-size: 13px; color: #38bdf8;">New Customer Inquiry</div>
                                <div style="font-size: 12px; color: var(--text-primary); margin-top: 2px;">{{ $inq->name }} ({{ $inq->email }})</div>
                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">{{ $inq->property->name ?? 'Portfolio Property' }} &bull; {{ $inq->created_at->diffForHumans() }}</div>
                            </div>
                            <a href="{{ route('admin.inquiries.index') }}" class="btn-action" style="font-size: 11px; padding: 6px 10px;">Respond</a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 6 CORE BUSINESS GRAPHS                                                    -->
    <!-- ========================================================================= -->

    <!-- ROW 1 OF GRAPHS: Revenue vs Expenses vs Profit (65%) & Property Inventory (35%) -->
    <div style="display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 24px; margin-bottom: 26px;">
        
        <!-- Graph 4: Revenue vs Expenses vs Profit -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary);">Financial Trajectory &bull; Revenue vs Expenses vs Profit</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Collections, operational overhead, and net margin ({{ ucwords(str_replace('_', ' ', $period)) }} in PKR)</p>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <span class="badge" style="background: rgba(34,197,94,0.15); color: #22c55e;">Revenue</span>
                    <a href="{{ route('admin.expenses.index') }}" class="badge" style="background: rgba(244,63,94,0.15); color: #fb7185; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Manage Expenses">
                        <span>Expenses</span>
                        <i data-lucide="arrow-up-right" style="width: 12px; height: 12px;"></i>
                    </a>
                    <span class="badge" style="background: rgba(244,196,48,0.15); color: var(--primary);">Net Profit</span>
                </div>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="revenueExpensesProfitChart"></canvas>
            </div>
        </div>

        <!-- Graph 1: Property Inventory Overview (Donut) -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary);">Property Inventory Overview</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Breakdown across sale, rent, lease, and sold</p>
                </div>
                <span class="badge badge-info" style="font-size: 11.5px;">{{ $stats['total_properties'] }} Total Assets</span>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="propertyInventoryChart"></canvas>
            </div>
        </div>

    </div>

    <!-- ROW 2 OF GRAPHS: Rent & Lease Collections (50%) & Sales Overview (50%) -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 26px;">
        
        <!-- Graph 3: Rent & Lease Collections (Comparative Bar) -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Rent &amp; Lease Collections</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">Monthly recurring rent vs contracted lease payments</p>
                </div>
                <div style="display: flex; gap: 6px;">
                    <span class="badge badge-success" style="font-size: 11px;">Rent</span>
                    <span class="badge badge-info" style="font-size: 11px;">Lease</span>
                </div>
            </div>
            <div style="height: 250px; position: relative;">
                <canvas id="rentLeaseCollectionsChart"></canvas>
            </div>
        </div>

        <!-- Graph 2: Sales Overview (Monthly Sales Revenue Bar + Badges) -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Sales Overview &amp; Closings</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">Capital acquisition and property transaction volume</p>
                </div>
                <a href="{{ route('admin.sales.index') }}" class="btn-action" style="font-size: 11.5px; padding: 5px 10px;">
                    <span>Sales Ledger</span>
                    <i data-lucide="arrow-right" style="width: 12px; height: 12px;"></i>
                </a>
            </div>

            <!-- Sales KPI mini badges -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px;">
                <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px;">
                    <div style="font-size: 10.5px; color: var(--text-muted); text-transform: uppercase;">Completed Sales</div>
                    <div style="font-size: 15px; font-weight: 700; color: var(--primary); margin-top: 2px;">{{ $salesOverviewChart['completed_sales_count'] }}</div>
                </div>
                <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px;">
                    <div style="font-size: 10.5px; color: var(--text-muted); text-transform: uppercase;">Sales Volume</div>
                    <div style="font-size: 14px; font-weight: 700; color: #22c55e; margin-top: 2px;">PKR {{ number_format($salesOverviewChart['sales_revenue']) }}</div>
                </div>
                <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px;">
                    <div style="font-size: 10.5px; color: var(--text-muted); text-transform: uppercase;">Remaining For Sale</div>
                    <div style="font-size: 15px; font-weight: 700; color: #f59e0b; margin-top: 2px;">{{ $salesOverviewChart['remaining_for_sale'] }} Listed</div>
                </div>
            </div>

            <div style="height: 190px; position: relative;">
                <canvas id="salesOverviewChart"></canvas>
            </div>
        </div>

    </div>

    <!-- ROW 3 OF GRAPHS: Sales Progress (50%) & Property Inquiries Pipeline (50%) -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 35px;">
        
        <!-- Graph 5: Sales Progress (Listed vs Sold vs Remaining) -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Sales Progress &amp; Liquidity</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">Listed for sale vs completed sales vs active inventory</p>
                </div>
                <span class="badge badge-warning" style="font-size: 11px;">{{ $salesProgressChart['sold_percentage'] }}% Sold</span>
            </div>

            <!-- Visual Progress Bar -->
            <div style="margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px;">
                    <span style="color: var(--text-muted);">Portfolio Liquidation Rate</span>
                    <span style="font-weight: 700; color: var(--primary);">{{ $salesProgressChart['sold'] }} of {{ $salesProgressChart['total_listed'] }} Sold</span>
                </div>
                <div style="width: 100%; height: 10px; background: rgba(255,255,255,0.06); border-radius: 6px; overflow: hidden; display: flex;">
                    <div style="width: {{ $salesProgressChart['sold_percentage'] }}%; background: linear-gradient(90deg, #22c55e, #16a34a); border-radius: 6px 0 0 6px;"></div>
                    <div style="width: {{ 100 - $salesProgressChart['sold_percentage'] }}%; background: #f59e0b;"></div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 16px; align-items: center;">
                <div style="height: 160px; position: relative;">
                    <canvas id="salesProgressChart"></canvas>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: var(--text-muted);">Total Listed For Sale</span>
                        <span style="font-weight: 700; color: var(--text-primary);">{{ $salesProgressChart['total_listed'] }} Properties</span>
                    </div>
                    <div style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: #22c55e;">Sold Properties</span>
                        <span style="font-weight: 700; color: #22c55e;">{{ $salesProgressChart['sold'] }} Sold</span>
                    </div>
                    <div style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.2); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: #f59e0b;">Remaining Inventory</span>
                        <span style="font-weight: 700; color: #f59e0b;">{{ $salesProgressChart['remaining'] }} Available</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graph 6: Property Inquiries Pipeline -->
        <div class="admin-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Property Inquiries Pipeline</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">Lead conversion stages and buyer/tenant requests</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn-action" style="font-size: 11.5px; padding: 5px 10px;">
                    <span>View All ({{ $stats['total_inquiries'] }})</span>
                </a>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 16px; align-items: center;">
                <div style="height: 190px; position: relative;">
                    <canvas id="propertyInquiriesChart"></canvas>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="background: rgba(56,189,248,0.08); border: 1px solid rgba(56,189,248,0.2); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: #38bdf8;">New Inquiries</span>
                        <span style="font-weight: 700; color: #38bdf8;">{{ $propertyInquiriesChart['New'] }}</span>
                    </div>
                    <div style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.2); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: #f59e0b;">Contacted / In Progress</span>
                        <span style="font-weight: 700; color: #f59e0b;">{{ $propertyInquiriesChart['Contacted / In Progress'] }}</span>
                    </div>
                    <div style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2); border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 12px; color: #22c55e;">Resolved / Closed</span>
                        <span style="font-weight: 700; color: #22c55e;">{{ $propertyInquiriesChart['Resolved / Closed'] }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- LOWER OPERATIONS: TOP PORTFOLIO ASSETS & RECENT INQUIRIES FEED            -->
    <!-- ========================================================================= -->
    <div style="display: grid; grid-template-columns: 1.4fr 1.6fr; gap: 24px; margin-bottom: 40px;">
        
        <!-- Top Portfolio Assets Table -->
        <div class="admin-card">
            <div style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Top Portfolio Assets</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">High-valuation flagship estates in major metropolitan hubs</p>
                </div>
                <a href="{{ route('admin.properties.index') }}" class="btn-action" style="font-size: 12px;">View All</a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Estate</th>
                            <th>City / Locality</th>
                            <th>Type</th>
                            <th style="text-align: right;">Valuation / Rent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProperties as $prop)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 38px; height: 38px; border-radius: 8px; overflow: hidden; background: #222; flex-shrink: 0;">
                                            <img src="{{ $prop->image ?: asset('images/property_cliffside.png') }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.properties.edit', $prop->id) }}" style="font-weight: 600; color: var(--text-primary); text-decoration: none;">{{ $prop->name }}</a>
                                            <div style="font-size: 11px; color: var(--text-muted);">{{ $prop->category }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: var(--text-primary);">{{ $prop->locality ? $prop->locality.', ' : '' }}{{ $prop->city }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info" style="font-size: 10.5px;">{{ $prop->type }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <span style="font-weight: 700; color: var(--primary); font-size: 12.5px;">{{ $prop->formatted_price }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; color: var(--text-muted);">No properties recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Inquiries & Activity Feed -->
        <div class="admin-card">
            <div style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-primary);">Recent Property Inquiries</h3>
                    <p style="margin: 3px 0 0 0; font-size: 12px; color: var(--text-muted);">Recent interactions with prospective buyers and tenants</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn-action" style="font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                    <span>All Inquiries</span>
                    <i data-lucide="arrow-right" style="width: 13px; height: 13px;"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Prospect</th>
                            <th>Target Property</th>
                            <th>Received</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latest_inquiries as $inquiry)
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-primary); font-size: 13px;">{{ $inquiry->name }}</div>
                                    <div style="font-size: 11.5px; color: var(--text-muted);">{{ $inquiry->email }}</div>
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: var(--text-primary);">{{ $inquiry->property->name ?? 'General Portfolio Inquiry' }}</span>
                                </td>
                                <td>
                                    <span style="font-size: 11.5px; color: var(--text-muted);">{{ $inquiry->created_at->diffForHumans() }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <span class="badge badge-{{ $inquiry->status == 'new' ? 'danger' : ($inquiry->status == 'resolved' ? 'success' : 'info') }}" style="font-size: 10.5px; text-transform: capitalize;">
                                        {{ $inquiry->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No customer inquiries logged yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Responsive Style Overrides -->
    <style>
        @media (max-width: 1280px) {
            .stats-grid-5 {
                grid-template-columns: repeat(3, 1fr) !important;
            }
            .stats-grid-6 {
                grid-template-columns: repeat(3, 1fr) !important;
            }
        }
        @media (max-width: 768px) {
            .stats-grid-5, .stats-grid-6 {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
        @media (max-width: 480px) {
            .stats-grid-5, .stats-grid-6 {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <!-- ========================================================================= -->
    <!-- 6 MULTI-COLOR CHART.JS CONFIGURATIONS                                     -->
    <!-- ========================================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.06)';
            const textColor = isDark ? '#94A3B8' : '#64748B';

            // ----------------------------------------------------
            // Graph 4: Revenue vs Expenses vs Profit (Line/Area)
            // ----------------------------------------------------
            const revExpProfitCtx = document.getElementById('revenueExpensesProfitChart').getContext('2d');
            new Chart(revExpProfitCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($revenueExpensesProfitChart['labels']) !!},
                    datasets: [
                        {
                            label: 'Total Revenue',
                            data: {!! json_encode($revenueExpensesProfitChart['revenue']) !!},
                            borderColor: '#22C55E',
                            backgroundColor: 'rgba(34, 197, 94, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#22C55E'
                        },
                        {
                            label: 'Total Expenses',
                            data: {!! json_encode($revenueExpensesProfitChart['expenses']) !!},
                            borderColor: '#FB7185',
                            backgroundColor: 'rgba(251, 113, 133, 0.10)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#FB7185'
                        },
                        {
                            label: 'Net Profit',
                            data: {!! json_encode($revenueExpensesProfitChart['profit']) !!},
                            borderColor: '#F4C430',
                            backgroundColor: 'rgba(244, 196, 48, 0.08)',
                            borderDash: [5, 5],
                            fill: false,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#F4C430'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { color: textColor, font: { size: 11 }, boxWidth: 12 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': PKR ' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: gridColor },
                            ticks: { color: textColor, font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: {
                                color: textColor,
                                font: { size: 11 },
                                callback: function(val) {
                                    return 'PKR ' + (val >= 1000000 ? (val/1000000).toFixed(1) + 'M' : (val/1000).toFixed(0) + 'k');
                                }
                            }
                        }
                    }
                }
            });

            // ----------------------------------------------------
            // Graph 1: Property Inventory Overview (Donut)
            // ----------------------------------------------------
            const invCtx = document.getElementById('propertyInventoryChart').getContext('2d');
            const invLabels = {!! json_encode(array_keys($propertyInventoryChart)) !!};
            const invValues = {!! json_encode(array_values($propertyInventoryChart)) !!};
            const totalInvCount = invValues.reduce((a, b) => a + b, 0);

            new Chart(invCtx, {
                type: 'doughnut',
                data: {
                    labels: totalInvCount > 0 ? invLabels : ['No Properties'],
                    datasets: [{
                        data: totalInvCount > 0 ? invValues : [1],
                        backgroundColor: totalInvCount > 0 ? [
                            '#F59E0B', // For Sale - Amber
                            '#38BDF8', // For Rent - Sky Blue
                            '#A855F7', // For Lease - Purple
                            '#818CF8', // Under Lease - Indigo
                            '#22C55E'  // Sold - Green
                        ] : ['rgba(255, 255, 255, 0.08)'],
                        borderWidth: 2,
                        borderColor: isDark ? '#0A0E17' : '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                font: { size: 11 },
                                boxWidth: 12,
                                padding: 12
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = Number(context.raw);
                                    const pct = totalInvCount > 0 ? ((val / totalInvCount) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${val} (${pct}%)`;
                                }
                            }
                        }
                    },
                    cutout: '64%'
                }
            });

            // ----------------------------------------------------
            // Graph 3: Rent & Lease Collections (Comparative Bar)
            // ----------------------------------------------------
            const rentLeaseCtx = document.getElementById('rentLeaseCollectionsChart').getContext('2d');
            new Chart(rentLeaseCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($rentLeaseCollectionsChart['labels']) !!},
                    datasets: [
                        {
                            label: 'Rent Collected',
                            data: {!! json_encode($rentLeaseCollectionsChart['rent']) !!},
                            backgroundColor: 'rgba(34, 197, 94, 0.85)',
                            borderColor: '#22C55E',
                            borderWidth: 1.5,
                            borderRadius: 6
                        },
                        {
                            label: 'Lease Payments',
                            data: {!! json_encode($rentLeaseCollectionsChart['lease']) !!},
                            backgroundColor: 'rgba(56, 189, 248, 0.85)',
                            borderColor: '#38BDF8',
                            borderWidth: 1.5,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { color: textColor, font: { size: 11 }, boxWidth: 12 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': PKR ' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: gridColor },
                            ticks: { color: textColor, font: { size: 10 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: {
                                color: textColor,
                                font: { size: 10 },
                                callback: function(val) {
                                    return (val >= 1000000 ? (val/1000000).toFixed(1) + 'M' : (val/1000).toFixed(0) + 'k');
                                }
                            }
                        }
                    }
                }
            });

            // ----------------------------------------------------
            // Graph 2: Sales Overview (Monthly Bar)
            // ----------------------------------------------------
            const salesCtx = document.getElementById('salesOverviewChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($salesOverviewChart['labels']) !!},
                    datasets: [{
                        label: 'Sales Revenue',
                        data: {!! json_encode($salesOverviewChart['data']) !!},
                        backgroundColor: 'rgba(244, 196, 48, 0.85)',
                        borderColor: '#F4C430',
                        borderWidth: 1.5,
                        borderRadius: 6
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
                                    return 'Sales: PKR ' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: gridColor },
                            ticks: { color: textColor, font: { size: 10 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: {
                                color: textColor,
                                font: { size: 10 },
                                callback: function(val) {
                                    return (val >= 1000000 ? (val/1000000).toFixed(1) + 'M' : (val/1000).toFixed(0) + 'k');
                                }
                            }
                        }
                    }
                }
            });

            // ----------------------------------------------------
            // Graph 5: Sales Progress (Donut Gauge)
            // ----------------------------------------------------
            const progCtx = document.getElementById('salesProgressChart').getContext('2d');
            const soldCount = {{ (int) $salesProgressChart['sold'] }};
            const remainingCount = {{ (int) $salesProgressChart['remaining'] }};
            const totalSalesPool = soldCount + remainingCount;

            new Chart(progCtx, {
                type: 'doughnut',
                data: {
                    labels: totalSalesPool > 0 ? ['Sold', 'Remaining Available'] : ['No Sales Pool'],
                    datasets: [{
                        data: totalSalesPool > 0 ? [soldCount, remainingCount] : [1],
                        backgroundColor: totalSalesPool > 0 ? ['#22C55E', '#F59E0B'] : ['rgba(255, 255, 255, 0.08)'],
                        borderWidth: 2,
                        borderColor: isDark ? '#0A0E17' : '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                font: { size: 10 },
                                boxWidth: 10,
                                padding: 8
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = Number(context.raw);
                                    const pct = totalSalesPool > 0 ? ((val / totalSalesPool) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${val} (${pct}%)`;
                                }
                            }
                        }
                    },
                    cutout: '62%'
                }
            });

            // ----------------------------------------------------
            // Graph 6: Property Inquiries Pipeline (Donut)
            // ----------------------------------------------------
            const inqCtx = document.getElementById('propertyInquiriesChart').getContext('2d');
            const inqLabels = {!! json_encode(array_keys($propertyInquiriesChart)) !!};
            const inqValues = {!! json_encode(array_values($propertyInquiriesChart)) !!};
            const totalInqCount = inqValues.reduce((a, b) => a + b, 0);

            new Chart(inqCtx, {
                type: 'doughnut',
                data: {
                    labels: totalInqCount > 0 ? inqLabels : ['No Inquiries'],
                    datasets: [{
                        data: totalInqCount > 0 ? inqValues : [1],
                        backgroundColor: totalInqCount > 0 ? [
                            '#38BDF8', // New - Sky Blue
                            '#F59E0B', // Contacted / In Progress - Amber
                            '#22C55E'  // Resolved / Closed - Emerald Green
                        ] : ['rgba(255, 255, 255, 0.08)'],
                        borderWidth: 2,
                        borderColor: isDark ? '#0A0E17' : '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                font: { size: 10 },
                                boxWidth: 10,
                                padding: 8
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = Number(context.raw);
                                    const pct = totalInqCount > 0 ? ((val / totalInqCount) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${val} (${pct}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        });

        // Re-render charts when theme changes
        window.addEventListener('rentbro:theme-changed', function () {
            location.reload();
        });
    </script>
@endsection
