<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Inquiry;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'all_time');

        // 1. Determine Date Boundaries
        $startDate = match ($period) {
            'today' => Carbon::today()->startOfDay(),
            'this_week' => Carbon::now()->startOfWeek(),
            'this_month' => Carbon::now()->startOfMonth(),
            'this_quarter' => Carbon::now()->startOfQuarter(),
            'this_year' => Carbon::now()->startOfYear(),
            default => null,
        };
        $endDate = $startDate ? Carbon::now()->endOfDay() : null;

        $startDay = $startDate ? $startDate->format('Y-m-d') : null;
        $endDay = $endDate ? $endDate->format('Y-m-d') : null;
        $startStr = $startDate ? $startDate->format('Y-m-d 00:00:00') : null;
        $endStr = $endDate ? $endDate->format('Y-m-d 23:59:59') : null;

        // 2. Base Filtered Queries for Active Period
        $paymentQuery = Payment::with('property');
        $expenseQuery = Expense::query();
        $maintenanceQuery = MaintenanceRequest::query();
        $inquiryQuery = Inquiry::query();

        if ($startDate && $endDate) {
            $paymentQuery->where(function ($q) use ($startDay, $endDay, $startStr, $endStr) {
                $q->whereBetween('payment_date', [$startDay, $endDay])
                    ->orWhereBetween('payment_date', [$startStr, $endStr]);
            });

            $expenseQuery->where(function ($q) use ($startDay, $endDay, $startStr, $endStr) {
                $q->whereBetween('expense_date', [$startDay, $endDay])
                    ->orWhereBetween('expense_date', [$startStr, $endStr]);
            });

            $maintenanceQuery->whereBetween('created_at', [$startStr, $endStr]);
            $inquiryQuery->whereBetween('created_at', [$startStr, $endStr]);
        }

        // 3. Property Inventory Breakdown (Real Database Counts)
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
            ->whereRaw('LOWER(status) IN (?, ?)', ['available', 'for_rent'])
            ->count();

        // 4. Financial Metrics for Active Period (Mathematically Unified)
        $paidPayments = (clone $paymentQuery)
            ->whereIn('status', ['paid', 'Received', 'Paid'])
            ->get();

        // Rent collected: payments with no sale attached and property type Rent (or no lease attached)
        $rentCollected = (float) $paidPayments->filter(function ($p) {
            if ($p->sale_id !== null) {
                return false;
            }
            if ($p->lease_id !== null) {
                return false;
            }
            if ($p->property && $p->property->type === 'Lease') {
                return false;
            }

            return true;
        })->sum('amount');

        // Lease payments: payments where lease_id is set or property type is Lease
        $leasePayments = (float) $paidPayments->filter(function ($p) {
            if ($p->sale_id !== null) {
                return false;
            }
            if ($p->lease_id !== null) {
                return true;
            }
            if ($p->property && $p->property->type === 'Lease') {
                return true;
            }

            return false;
        })->sum('amount');

        // Sales revenue: payments where sale_id is set
        $salesRevenue = (float) $paidPayments->filter(function ($p) {
            return $p->sale_id !== null;
        })->sum('amount');

        // Total Revenue = Sales Revenue + Rent Collected + Lease Payments
        $totalRevenue = (float) ($salesRevenue + $rentCollected + $leasePayments);

        // Operating Expenses = Expenses + Maintenance Costs
        $actualExpensesSum = (float) (clone $expenseQuery)->sum('amount');
        $maintenanceCostSum = (float) (clone $maintenanceQuery)->sum('cost');
        $totalExpenses = (float) ($actualExpensesSum + $maintenanceCostSum);

        // Net Profit = Total Revenue - Total Expenses
        $netProfit = (float) ($totalRevenue - $totalExpenses);

        // Inquiries Summary
        $totalInquiries = (clone $inquiryQuery)->count();
        $newInquiries = (clone $inquiryQuery)->where('status', 'new')->count();
        $pendingInquiries = (clone $inquiryQuery)->whereIn('status', ['contacted', 'in_progress'])->count();
        $resolvedInquiries = (clone $inquiryQuery)->whereIn('status', ['resolved', 'closed'])->count();

        // Pending Payments
        $pendingPaymentsAmount = (float) (clone $paymentQuery)->whereIn('status', ['Pending', 'pending'])->sum('amount');

        $stats = [
            // Row 1 — Property Inventory
            'total_properties' => $totalProperties,
            'available_properties' => $availableProperties,
            'for_sale_properties' => $forSaleProperties,
            'for_rent_properties' => $forRentProperties,
            'under_lease_properties' => $underLease,

            // Row 2 — Business & Finance
            'sold_properties' => $soldProperties,
            'rent_collected' => $rentCollected,
            'formatted_rent_collected' => 'PKR '.number_format($rentCollected),
            'lease_payments' => $leasePayments,
            'formatted_lease_payments' => 'PKR '.number_format($leasePayments),
            'sales_revenue' => $salesRevenue,
            'formatted_sales_revenue' => 'PKR '.number_format($salesRevenue),
            'total_revenue' => $totalRevenue,
            'formatted_total_revenue' => 'PKR '.number_format($totalRevenue),
            'total_expenses' => $totalExpenses,
            'formatted_total_expenses' => 'PKR '.number_format($totalExpenses),
            'net_profit' => $netProfit,
            'formatted_net_profit' => ($netProfit < 0 ? '-' : '').'PKR '.number_format(abs($netProfit)),

            // Supplementary Metrics
            'pending_payments_amount' => $pendingPaymentsAmount,
            'formatted_pending_payments' => 'PKR '.number_format($pendingPaymentsAmount),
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

        // ----------------------------------------------------
        // Period-Adaptive Bucketing for Charts
        // ----------------------------------------------------
        $labels = [];
        $revenueData = [];
        $expenseData = [];
        $profitData = [];
        $rentData = [];
        $leaseData = [];
        $salesData = [];

        switch ($period) {
            case 'today':
                $hourSlots = [
                    ['label' => '04:00 AM', 'start' => 0, 'end' => 3],
                    ['label' => '08:00 AM', 'start' => 4, 'end' => 7],
                    ['label' => '12:00 PM', 'start' => 8, 'end' => 11],
                    ['label' => '04:00 PM', 'start' => 12, 'end' => 15],
                    ['label' => '08:00 PM', 'start' => 16, 'end' => 19],
                    ['label' => '11:59 PM', 'start' => 20, 'end' => 23],
                ];

                $todayDate = Carbon::today()->format('Y-m-d');
                $todayPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                    ->where(function ($q) use ($todayDate, $startStr, $endStr) {
                        $q->where('payment_date', $todayDate)
                            ->orWhereBetween('payment_date', [$startStr, $endStr]);
                    })->get();

                $todayExpenses = Expense::where(function ($q) use ($todayDate, $startStr, $endStr) {
                    $q->where('expense_date', $todayDate)
                        ->orWhereBetween('expense_date', [$startStr, $endStr]);
                })->get();

                $todayMaintenance = MaintenanceRequest::whereBetween('created_at', [$startStr, $endStr])
                    ->where('cost', '>', 0)
                    ->get();

                foreach ($hourSlots as $slot) {
                    $labels[] = $slot['label'];

                    $slotRent = (float) $todayPayments->filter(function ($p) use ($slot) {
                        if ($p->sale_id !== null || $p->lease_id !== null || ($p->property && $p->property->type === 'Lease')) {
                            return false;
                        }
                        $hour = $p->created_at ? (int) $p->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('amount');

                    $slotLease = (float) $todayPayments->filter(function ($p) use ($slot) {
                        if ($p->sale_id !== null) {
                            return false;
                        }
                        if ($p->lease_id === null && (! $p->property || $p->property->type !== 'Lease')) {
                            return false;
                        }
                        $hour = $p->created_at ? (int) $p->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('amount');

                    $slotSales = (float) $todayPayments->filter(function ($p) use ($slot) {
                        if ($p->sale_id === null) {
                            return false;
                        }
                        $hour = $p->created_at ? (int) $p->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('amount');

                    $slotExpense = (float) $todayExpenses->filter(function ($e) use ($slot) {
                        $hour = $e->created_at ? (int) $e->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('amount') + (float) $todayMaintenance->filter(function ($m) use ($slot) {
                        $hour = $m->created_at ? (int) $m->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('cost');

                    $slotRev = (float) ($slotRent + $slotLease + $slotSales);
                    $rentData[] = $slotRent;
                    $leaseData[] = $slotLease;
                    $salesData[] = $slotSales;
                    $revenueData[] = $slotRev;
                    $expenseData[] = $slotExpense;
                    $profitData[] = (float) ($slotRev - $slotExpense);
                }
                break;

            case 'this_week':
                $startOfWeek = Carbon::now()->startOfWeek();
                for ($d = 0; $d < 7; $d++) {
                    $day = $startOfWeek->copy()->addDays($d);
                    $labels[] = $day->format('D, M d');
                    $dayStr = $day->format('Y-m-d');
                    $dayStart = $day->format('Y-m-d 00:00:00');
                    $dayEnd = $day->format('Y-m-d 23:59:59');

                    $dayPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                        ->where(function ($q) use ($dayStr, $dayStart, $dayEnd) {
                            $q->where('payment_date', $dayStr)
                                ->orWhereBetween('payment_date', [$dayStart, $dayEnd]);
                        })->get();

                    $dayRent = (float) $dayPayments->filter(fn ($p) => $p->sale_id === null && $p->lease_id === null && (! $p->property || $p->property->type !== 'Lease'))->sum('amount');
                    $dayLease = (float) $dayPayments->filter(fn ($p) => $p->sale_id === null && ($p->lease_id !== null || ($p->property && $p->property->type === 'Lease')))->sum('amount');
                    $daySales = (float) $dayPayments->filter(fn ($p) => $p->sale_id !== null)->sum('amount');

                    $dayExpense = (float) Expense::where(function ($q) use ($dayStr, $dayStart, $dayEnd) {
                        $q->where('expense_date', $dayStr)
                            ->orWhereBetween('expense_date', [$dayStart, $dayEnd]);
                    })->sum('amount') + (float) MaintenanceRequest::whereBetween('created_at', [$dayStart, $dayEnd])->sum('cost');

                    $dayRev = (float) ($dayRent + $dayLease + $daySales);
                    $rentData[] = $dayRent;
                    $leaseData[] = $dayLease;
                    $salesData[] = $daySales;
                    $revenueData[] = $dayRev;
                    $expenseData[] = $dayExpense;
                    $profitData[] = (float) ($dayRev - $dayExpense);
                }
                break;

            case 'this_month':
                $year = Carbon::now()->year;
                $month = Carbon::now()->month;
                $endOfMonthDay = Carbon::now()->endOfMonth()->day;

                $weeks = [
                    ['label' => 'Week 1 (1-7)', 'start' => Carbon::create($year, $month, 1)->startOfDay(), 'end' => Carbon::create($year, $month, 7)->endOfDay()],
                    ['label' => 'Week 2 (8-14)', 'start' => Carbon::create($year, $month, 8)->startOfDay(), 'end' => Carbon::create($year, $month, 14)->endOfDay()],
                    ['label' => 'Week 3 (15-21)', 'start' => Carbon::create($year, $month, 15)->startOfDay(), 'end' => Carbon::create($year, $month, 21)->endOfDay()],
                    ['label' => 'Week 4 (22-'.$endOfMonthDay.')', 'start' => Carbon::create($year, $month, 22)->startOfDay(), 'end' => Carbon::now()->endOfMonth()],
                ];

                foreach ($weeks as $w) {
                    $labels[] = $w['label'];
                    $wStartDay = $w['start']->format('Y-m-d');
                    $wEndDay = $w['end']->format('Y-m-d');
                    $wStartStr = $w['start']->format('Y-m-d H:i:s');
                    $wEndStr = $w['end']->format('Y-m-d H:i:s');

                    $wPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                        ->where(function ($q) use ($wStartDay, $wEndDay, $wStartStr, $wEndStr) {
                            $q->whereBetween('payment_date', [$wStartDay, $wEndDay])
                                ->orWhereBetween('payment_date', [$wStartStr, $wEndStr]);
                        })->get();

                    $wRent = (float) $wPayments->filter(fn ($p) => $p->sale_id === null && $p->lease_id === null && (! $p->property || $p->property->type !== 'Lease'))->sum('amount');
                    $wLease = (float) $wPayments->filter(fn ($p) => $p->sale_id === null && ($p->lease_id !== null || ($p->property && $p->property->type === 'Lease')))->sum('amount');
                    $wSales = (float) $wPayments->filter(fn ($p) => $p->sale_id !== null)->sum('amount');

                    $wExpense = (float) Expense::where(function ($q) use ($wStartDay, $wEndDay, $wStartStr, $wEndStr) {
                        $q->whereBetween('expense_date', [$wStartDay, $wEndDay])
                            ->orWhereBetween('expense_date', [$wStartStr, $wEndStr]);
                    })->sum('amount') + (float) MaintenanceRequest::whereBetween('created_at', [$wStartStr, $wEndStr])->sum('cost');

                    $wRev = (float) ($wRent + $wLease + $wSales);
                    $rentData[] = $wRent;
                    $leaseData[] = $wLease;
                    $salesData[] = $wSales;
                    $revenueData[] = $wRev;
                    $expenseData[] = $wExpense;
                    $profitData[] = (float) ($wRev - $wExpense);
                }
                break;

            case 'this_quarter':
                $quarterStart = Carbon::now()->startOfQuarter();
                for ($m = 0; $m < 3; $m++) {
                    $monthCarbon = $quarterStart->copy()->addMonths($m);
                    $labels[] = $monthCarbon->format('M Y');
                    $mStart = $monthCarbon->copy()->startOfMonth();
                    $mEnd = $monthCarbon->copy()->endOfMonth();
                    $mStartDay = $mStart->format('Y-m-d');
                    $mEndDay = $mEnd->format('Y-m-d');
                    $mStartStr = $mStart->format('Y-m-d 00:00:00');
                    $mEndStr = $mEnd->format('Y-m-d 23:59:59');

                    $mPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                        ->where(function ($q) use ($mStartDay, $mEndDay, $mStartStr, $mEndStr) {
                            $q->whereBetween('payment_date', [$mStartDay, $mEndDay])
                                ->orWhereBetween('payment_date', [$mStartStr, $mEndStr]);
                        })->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && $p->lease_id === null && (! $p->property || $p->property->type !== 'Lease'))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && ($p->lease_id !== null || ($p->property && $p->property->type === 'Lease')))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $p->sale_id !== null)->sum('amount');

                    $mExpense = (float) Expense::where(function ($q) use ($mStartDay, $mEndDay, $mStartStr, $mEndStr) {
                        $q->whereBetween('expense_date', [$mStartDay, $mEndDay])
                            ->orWhereBetween('expense_date', [$mStartStr, $mEndStr]);
                    })->sum('amount') + (float) MaintenanceRequest::whereBetween('created_at', [$mStartStr, $mEndStr])->sum('cost');

                    $mRev = (float) ($mRent + $mLease + $mSales);
                    $rentData[] = $mRent;
                    $leaseData[] = $mLease;
                    $salesData[] = $mSales;
                    $revenueData[] = $mRev;
                    $expenseData[] = $mExpense;
                    $profitData[] = (float) ($mRev - $mExpense);
                }
                break;

            case 'this_year':
                $currentYear = Carbon::now()->year;
                for ($m = 1; $m <= 12; $m++) {
                    $monthCarbon = Carbon::create($currentYear, $m, 1);
                    $labels[] = $monthCarbon->format('M');
                    $mStart = $monthCarbon->copy()->startOfMonth();
                    $mEnd = $monthCarbon->copy()->endOfMonth();
                    $mStartDay = $mStart->format('Y-m-d');
                    $mEndDay = $mEnd->format('Y-m-d');
                    $mStartStr = $mStart->format('Y-m-d 00:00:00');
                    $mEndStr = $mEnd->format('Y-m-d 23:59:59');

                    $mPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                        ->where(function ($q) use ($mStartDay, $mEndDay, $mStartStr, $mEndStr) {
                            $q->whereBetween('payment_date', [$mStartDay, $mEndDay])
                                ->orWhereBetween('payment_date', [$mStartStr, $mEndStr]);
                        })->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && $p->lease_id === null && (! $p->property || $p->property->type !== 'Lease'))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && ($p->lease_id !== null || ($p->property && $p->property->type === 'Lease')))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $p->sale_id !== null)->sum('amount');

                    $mExpense = (float) Expense::where(function ($q) use ($mStartDay, $mEndDay, $mStartStr, $mEndStr) {
                        $q->whereBetween('expense_date', [$mStartDay, $mEndDay])
                            ->orWhereBetween('expense_date', [$mStartStr, $mEndStr]);
                    })->sum('amount') + (float) MaintenanceRequest::whereBetween('created_at', [$mStartStr, $mEndStr])->sum('cost');

                    $mRev = (float) ($mRent + $mLease + $mSales);
                    $rentData[] = $mRent;
                    $leaseData[] = $mLease;
                    $salesData[] = $mSales;
                    $revenueData[] = $mRev;
                    $expenseData[] = $mExpense;
                    $profitData[] = (float) ($mRev - $mExpense);
                }
                break;

            default: // all_time (Past 6 months leading to current)
                for ($i = 5; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M Y');
                    $start = $month->copy()->startOfMonth();
                    $end = $month->copy()->endOfMonth();
                    $startDay = $start->format('Y-m-d');
                    $endDay = $end->format('Y-m-d');
                    $startStr = $start->format('Y-m-d 00:00:00');
                    $endStr = $end->format('Y-m-d 23:59:59');

                    $mPayments = Payment::with('property')->whereIn('status', ['paid', 'Received', 'Paid'])
                        ->where(function ($q) use ($startDay, $endDay, $startStr, $endStr) {
                            $q->whereBetween('payment_date', [$startDay, $endDay])
                                ->orWhereBetween('payment_date', [$startStr, $endStr]);
                        })->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && $p->lease_id === null && (! $p->property || $p->property->type !== 'Lease'))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $p->sale_id === null && ($p->lease_id !== null || ($p->property && $p->property->type === 'Lease')))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $p->sale_id !== null)->sum('amount');

                    $mExpense = (float) Expense::where(function ($q) use ($startDay, $endDay, $startStr, $endStr) {
                        $q->whereBetween('expense_date', [$startDay, $endDay])
                            ->orWhereBetween('expense_date', [$startStr, $endStr]);
                    })->sum('amount') + (float) MaintenanceRequest::whereBetween('created_at', [$startStr, $endStr])->sum('cost');

                    $mRev = (float) ($mRent + $mLease + $mSales);
                    $rentData[] = $mRent;
                    $leaseData[] = $mLease;
                    $salesData[] = $mSales;
                    $revenueData[] = $mRev;
                    $expenseData[] = $mExpense;
                    $profitData[] = (float) ($mRev - $mExpense);
                }
                break;
        }

        // ----------------------------------------------------
        // Chart 1: Property Inventory Overview (Donut)
        // ----------------------------------------------------
        $propertyInventoryChart = [
            'For Sale' => $availForSale,
            'For Rent' => $availForRent,
            'For Lease' => $availForLease,
            'Under Lease' => $underLease,
            'Sold' => $soldProperties,
        ];

        // ----------------------------------------------------
        // Chart 2: Sales Overview (Monthly Sales Revenue + KPIs)
        // ----------------------------------------------------
        $salesOverviewChart = [
            'labels' => $labels,
            'data' => $salesData,
            'completed_sales_count' => Sale::count(),
            'sales_revenue' => $salesRevenue,
            'remaining_for_sale' => $forSaleProperties,
        ];

        // ----------------------------------------------------
        // Chart 3: Rent & Lease Collections (Comparative Bar)
        // ----------------------------------------------------
        $rentLeaseCollectionsChart = [
            'labels' => $labels,
            'rent' => $rentData,
            'lease' => $leaseData,
        ];

        // ----------------------------------------------------
        // Chart 4: Revenue vs Expenses vs Profit (Line/Area)
        // ----------------------------------------------------
        $revenueExpensesProfitChart = [
            'labels' => $labels,
            'revenue' => $revenueData,
            'expenses' => $expenseData,
            'profit' => $profitData,
        ];

        // ----------------------------------------------------
        // Chart 5: Sales Progress (Listed vs Sold vs Remaining)
        // ----------------------------------------------------
        $totalSalesPool = $soldProperties + $forSaleProperties;
        $salesProgressChart = [
            'total_listed' => $totalSalesPool,
            'sold' => $soldProperties,
            'remaining' => $forSaleProperties,
            'sold_percentage' => $totalSalesPool > 0 ? round(($soldProperties / $totalSalesPool) * 100, 1) : 0,
        ];

        // ----------------------------------------------------
        // Chart 6: Property Inquiries (Status Breakdown)
        // ----------------------------------------------------
        $propertyInquiriesChart = [
            'New' => $newInquiries,
            'Contacted / In Progress' => $pendingInquiries,
            'Resolved / Closed' => $resolvedInquiries,
        ];

        // Actionable Alerts (Pending Payments & New Inquiries)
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
