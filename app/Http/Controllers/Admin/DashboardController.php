<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected FinancialService $financialService
    ) {}

    public function index(Request $request)
    {
        $period = $request->query('period', 'all_time');

        // 1. Determine Date Boundaries
        $range = $this->financialService->getDateRangeForPeriod($period);
        $startDate = $range['start'];
        $endDate = $range['end'];
        $startDay = $range['startDay'];
        $endDay = $range['endDay'];
        $startStr = $range['startStr'];
        $endStr = $range['endStr'];

        // 2. Property Inventory Breakdown (Real Database Counts)
        $totalProperties = Property::count();
        $availableProperties = Property::whereRaw('LOWER(status) IN (?, ?, ?)', ['available', 'for_rent', 'for_sale'])->count();

        // Mutually exclusive inventory breakdown for Graph 1
        $availForSale = Property::whereIn('type', ['Buy', 'Sale'])
            ->whereRaw('LOWER(status) IN (?, ?, ?)', ['available', 'for_rent', 'for_sale'])
            ->count();

        $availForRent = Property::where('type', 'Rent')
            ->whereRaw('LOWER(status) IN (?, ?, ?)', ['available', 'for_rent', 'for_sale'])
            ->count();

        $availForLease = Property::where('type', 'Lease')
            ->whereRaw('LOWER(status) IN (?, ?, ?)', ['available', 'for_rent', 'for_sale'])
            ->count();

        $underLease = Property::whereRaw('LOWER(status) IN (?, ?, ?)', ['leased', 'occupied', 'rented'])->count();
        if ($underLease === 0) {
            $underLease = Lease::whereRaw('LOWER(status) = ?', ['active'])->count();
        }

        $soldProperties = Property::whereRaw('LOWER(status) = ?', ['sold'])->count();

        // KPI Specific filters
        $forSaleProperties = Property::whereIn('type', ['Buy', 'Sale'])
            ->whereRaw('LOWER(status) NOT IN (?, ?)', ['sold', 'Sold'])
            ->count();

        $forRentProperties = Property::where('type', 'Rent')
            ->whereRaw('LOWER(status) IN (?, ?, ?)', ['available', 'for_rent'])
            ->count();

        // 3. Authoritative Financial Metrics for Active Period via FinancialService
        $salesRevenue = $this->financialService->getSalesRevenue($startDay, $endDay);
        $rentCollected = $this->financialService->getRentRevenue($startDay, $endDay);
        $leasePayments = $this->financialService->getLeaseRevenue($startDay, $endDay);
        $totalRevenue = $this->financialService->getTotalRevenue($startDay, $endDay);
        $totalExpenses = $this->financialService->getTotalExpenses($startDay, $endDay);
        $netProfit = $this->financialService->getNetProfit($startDay, $endDay);
        $outstandingSalesBalance = $this->financialService->getOutstandingSalesBalance($startDay, $endDay);
        $pendingPaymentsAmount = $this->financialService->getPendingPaymentsTotal($startDay, $endDay);

        // 4. Inquiries Summary
        $inquiryQuery = Inquiry::query();
        if ($startDate && $endDate) {
            $inquiryQuery->whereBetween('created_at', [$startStr, $endStr]);
        }
        $totalInquiries = (clone $inquiryQuery)->count();
        $newInquiries = (clone $inquiryQuery)->where('status', 'new')->count();
        $pendingInquiries = (clone $inquiryQuery)->whereIn('status', ['contacted', 'in_progress'])->count();
        $resolvedInquiries = (clone $inquiryQuery)->whereIn('status', ['resolved', 'closed'])->count();

        $stats = [
            // Row 1 — Property Inventory (6 KPIs)
            'total_properties' => $totalProperties,
            'available_properties' => $availableProperties,
            'for_sale_properties' => $forSaleProperties,
            'for_rent_properties' => $forRentProperties,
            'under_lease_properties' => $underLease,
            'sold_properties' => $soldProperties,

            // Row 2 — Authoritative Financials (8 KPIs)
            'sales_revenue' => $salesRevenue,
            'formatted_sales_revenue' => 'PKR '.number_format($salesRevenue),
            'rent_collected' => $rentCollected,
            'formatted_rent_collected' => 'PKR '.number_format($rentCollected),
            'lease_payments' => $leasePayments,
            'formatted_lease_payments' => 'PKR '.number_format($leasePayments),
            'total_revenue' => $totalRevenue,
            'formatted_total_revenue' => 'PKR '.number_format($totalRevenue),
            'total_expenses' => $totalExpenses,
            'formatted_total_expenses' => 'PKR '.number_format($totalExpenses),
            'net_profit' => $netProfit,
            'formatted_net_profit' => ($netProfit < 0 ? '-' : '').'PKR '.number_format(abs($netProfit)),
            'outstanding_sales_balance' => $outstandingSalesBalance,
            'formatted_outstanding_sales_balance' => 'PKR '.number_format($outstandingSalesBalance),
            'pending_payments_amount' => $pendingPaymentsAmount,
            'pending_payments' => $pendingPaymentsAmount,
            'formatted_pending_payments' => 'PKR '.number_format($pendingPaymentsAmount),

            // Supplementary Metrics
            'total_inquiries' => $totalInquiries,
            'new_inquiries' => $newInquiries,
            'pending_inquiries' => $pendingInquiries,
            'resolved_inquiries' => $resolvedInquiries,

            // Backwards compatibility aliases
            'rental_revenue' => $rentCollected,
            'operating_expenses' => $totalExpenses,
            'net_income' => $netProfit,
            'formatted_net_income' => ($netProfit < 0 ? '-' : '').'PKR '.number_format(abs($netProfit)),
        ];

        // 5. Period-Adaptive Bucketing for Charts
        $chartData = $this->financialService->getChartDataForPeriod($period);
        $labels = $chartData['labels'];
        $revenueData = $chartData['revenue'];
        $expenseData = $chartData['expenses'];
        $profitData = $chartData['profit'];
        $rentData = $chartData['rent'];
        $leaseData = $chartData['lease'];
        $salesData = $chartData['sales'];

        // Chart 1: Property Inventory Overview (Donut)
        $propertyInventoryChart = [
            'For Sale' => $availForSale,
            'For Rent' => $availForRent,
            'For Lease' => $availForLease,
            'Under Lease' => $underLease,
            'Sold' => $soldProperties,
        ];

        // Chart 2: Sales Overview
        $salesOverviewChart = [
            'labels' => $labels,
            'data' => $salesData,
            'completed_sales_count' => Sale::count(),
            'sales_revenue' => $salesRevenue,
            'remaining_for_sale' => $forSaleProperties,
        ];

        // Chart 3: Rent & Lease Collections
        $rentLeaseCollectionsChart = [
            'labels' => $labels,
            'rent' => $rentData,
            'lease' => $leaseData,
        ];

        // Chart 4: Revenue vs Expenses vs Profit
        $revenueExpensesProfitChart = [
            'labels' => $labels,
            'revenue' => $revenueData,
            'expenses' => $expenseData,
            'profit' => $profitData,
        ];

        // Chart 5: Sales Progress
        $totalSalesPool = $soldProperties + $forSaleProperties;
        $salesProgressChart = [
            'total_listed' => $totalSalesPool,
            'sold' => $soldProperties,
            'remaining' => $forSaleProperties,
            'sold_percentage' => $totalSalesPool > 0 ? round(($soldProperties / $totalSalesPool) * 100, 1) : 0,
        ];

        // Chart 6: Property Inquiries
        $propertyInquiriesChart = [
            'New' => $newInquiries,
            'Contacted / In Progress' => $pendingInquiries,
            'Resolved / Closed' => $resolvedInquiries,
        ];

        // Actionable Alerts
        $alerts = [
            'pending_payments' => Payment::with('property')->whereIn('status', ['Pending', 'pending'])->latest()->take(3)->get(),
            'new_inquiries' => Inquiry::with('property')->where('status', 'new')->latest()->take(3)->get(),
        ];

        // Recent Operations & Feed
        $topProperties = Property::orderByDesc('price')->orderByDesc('rent_price')->take(5)->get();
        $recent_properties = Property::latest()->take(5)->get();
        $latest_inquiries = Inquiry::with('property')->latest()->take(5)->get();
        $recent_payments = Payment::with(['property', 'receiver'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'period',
            'stats',
            'propertyInventoryChart',
            'salesOverviewChart',
            'rentLeaseCollectionsChart',
            'revenueExpensesProfitChart',
            'salesProgressChart',
            'propertyInquiriesChart',
            'alerts',
            'topProperties',
            'recent_properties',
            'latest_inquiries',
            'recent_payments'
        ));
    }
}
