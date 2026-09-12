<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use Carbon\Carbon;

class FinancialService
{
    /**
     * Standardize Date Boundaries for Period Filtering
     */
    public function getDateRangeForPeriod(?string $period): array
    {
        $startDate = match ($period) {
            'today' => Carbon::today()->startOfDay(),
            'this_week' => Carbon::now()->startOfWeek(),
            'this_month' => Carbon::now()->startOfMonth(),
            'this_quarter' => Carbon::now()->startOfQuarter(),
            'this_year' => Carbon::now()->startOfYear(),
            default => null,
        };

        $endDate = $startDate ? Carbon::now()->endOfDay() : null;

        return [
            'start' => $startDate,
            'end' => $endDate,
            'startDay' => $startDate ? $startDate->format('Y-m-d') : null,
            'endDay' => $endDate ? $endDate->format('Y-m-d') : null,
            'startStr' => $startDate ? $startDate->format('Y-m-d 00:00:00') : null,
            'endStr' => $endDate ? $endDate->format('Y-m-d 23:59:59') : null,
        ];
    }

    /**
     * Apply robust date filtering matching both Y-m-d and Y-m-d H:i:s
     */
    protected function applyDateFilter($query, string $column, ?string $startDate, ?string $endDate)
    {
        if ($startDate && $endDate) {
            $startDay = substr($startDate, 0, 10);
            $endDay = substr($endDate, 0, 10);
            $startStr = $startDay.' 00:00:00';
            $endStr = $endDay.' 23:59:59';

            $query->where(function ($q) use ($column, $startDay, $endDay, $startStr, $endStr) {
                $q->whereBetween($column, [$startDay, $endDay])
                    ->orWhereBetween($column, [$startStr, $endStr]);
            });
        }

        return $query;
    }

    /**
     * Determine if a payment is classified as Sale Revenue
     */
    public function isSalePayment(Payment $payment): bool
    {
        return in_array($payment->type, ['sale', 'token'], true) || $payment->sale_id !== null;
    }

    /**
     * Determine if a payment is classified as Lease Revenue
     */
    public function isLeasePayment(Payment $payment): bool
    {
        if ($this->isSalePayment($payment)) {
            return false;
        }

        return $payment->type === 'lease'
            || $payment->lease_id !== null
            || ($payment->property !== null && $payment->property->type === 'Lease');
    }

    /**
     * Determine if a payment is classified as Rent Revenue (Standard Inflows)
     */
    public function isRentPayment(Payment $payment): bool
    {
        return ! $this->isSalePayment($payment) && ! $this->isLeasePayment($payment);
    }

    /**
     * Authoritative Sales Revenue (Actual Received Cash from Sales / Tokens)
     */
    public function getSalesRevenue(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Payment::whereIn('status', ['received', 'paid', 'Received', 'Paid'])
            ->where(function ($q) {
                $q->whereIn('type', ['sale', 'token'])
                    ->orWhereNotNull('sale_id');
            });

        $this->applyDateFilter($query, 'payment_date', $startDate, $endDate);

        return (float) $query->sum('amount');
    }

    /**
     * Authoritative Rent Revenue (Actual Received Cash from Tenancies / Standard Inflows)
     */
    public function getRentRevenue(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Payment::whereIn('status', ['received', 'paid', 'Received', 'Paid'])
            ->whereNull('sale_id')
            ->where(function ($tq) {
                $tq->whereNull('type')
                    ->orWhereNotIn('type', ['sale', 'token', 'lease']);
            })
            ->whereNull('lease_id')
            ->whereDoesntHave('property', function ($pq) {
                $pq->where('type', 'Lease');
            });

        $this->applyDateFilter($query, 'payment_date', $startDate, $endDate);

        return (float) $query->sum('amount');
    }

    /**
     * Authoritative Lease Revenue (Actual Received Cash from Long-term Leases)
     */
    public function getLeaseRevenue(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Payment::whereIn('status', ['received', 'paid', 'Received', 'Paid'])
            ->whereNull('sale_id')
            ->where(function ($tq) {
                $tq->whereNull('type')
                    ->orWhereNotIn('type', ['sale', 'token']);
            })
            ->where(function ($sq) {
                $sq->where('type', 'lease')
                    ->orWhereNotNull('lease_id')
                    ->orWhereHas('property', function ($pq) {
                        $pq->where('type', 'Lease');
                    });
            });

        $this->applyDateFilter($query, 'payment_date', $startDate, $endDate);

        return (float) $query->sum('amount');
    }

    /**
     * Authoritative Total Revenue (Sales + Rent + Lease Received)
     */
    public function getTotalRevenue(?string $startDate = null, ?string $endDate = null): float
    {
        return (float) (
            $this->getSalesRevenue($startDate, $endDate) +
            $this->getRentRevenue($startDate, $endDate) +
            $this->getLeaseRevenue($startDate, $endDate)
        );
    }

    /**
     * Authoritative Total Operating Expenses (Single source of truth: expenses table)
     */
    public function getTotalExpenses(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Expense::query();

        $this->applyDateFilter($query, 'expense_date', $startDate, $endDate);

        return (float) $query->sum('amount');
    }

    /**
     * Authoritative Net Profit (Total Revenue - Total Expenses)
     */
    public function getNetProfit(?string $startDate = null, ?string $endDate = null): float
    {
        return (float) ($this->getTotalRevenue($startDate, $endDate) - $this->getTotalExpenses($startDate, $endDate));
    }

    /**
     * Total Agreed Sales Count
     */
    public function getTotalSalesCount(?string $startDate = null, ?string $endDate = null): int
    {
        $query = Sale::query();

        $this->applyDateFilter($query, 'sale_date', $startDate, $endDate);

        return $query->count();
    }

    /**
     * Total Agreed Sales Volume (Agreed Sale Prices)
     */
    public function getTotalSalesVolume(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Sale::query();

        $this->applyDateFilter($query, 'sale_date', $startDate, $endDate);

        return (float) $query->sum('final_sale_price');
    }

    /**
     * Total Outstanding Sale Balance (Agreed Prices - Total Received Payments)
     */
    public function getOutstandingSalesBalance(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Sale::with('payments');

        $this->applyDateFilter($query, 'sale_date', $startDate, $endDate);

        $sales = $query->get();
        $totalAgreed = (float) $sales->sum('final_sale_price');
        $totalPaid = (float) $sales->sum(fn ($s) => $s->total_paid);

        return max(0.0, $totalAgreed - $totalPaid);
    }

    /**
     * Total Amount in Pending Clearance Payments
     */
    public function getPendingPaymentsTotal(?string $startDate = null, ?string $endDate = null): float
    {
        $query = Payment::whereIn('status', ['pending', 'Pending']);

        $this->applyDateFilter($query, 'payment_date', $startDate, $endDate);

        return (float) $query->sum('amount');
    }

    /**
     * Complete Settlement Summary for a specific Sale
     */
    public function getSaleSettlementSummary(Sale $sale): array
    {
        $salePrice = (float) $sale->final_sale_price;
        $totalPaid = (float) $sale->total_paid;
        $outstanding = max(0.0, $salePrice - $totalPaid);
        $progressPct = $salePrice > 0 ? min(100.0, round(($totalPaid / $salePrice) * 100, 1)) : 0.0;

        return [
            'agreed_price' => $salePrice,
            'formatted_agreed_price' => 'PKR '.number_format($salePrice),
            'total_paid' => $totalPaid,
            'formatted_total_paid' => 'PKR '.number_format($totalPaid),
            'outstanding_balance' => $outstanding,
            'formatted_outstanding_balance' => 'PKR '.number_format($outstanding),
            'is_fully_paid' => $outstanding <= 0.0 && $totalPaid > 0.0,
            'progress_percentage' => $progressPct,
            'payments_count' => $sale->payments()->count(),
        ];
    }

    /**
     * Period-Adaptive Bucketed Chart Data using payment_date & expense_date
     */
    public function getChartDataForPeriod(string $period): array
    {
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
                $todayPayments = Payment::with('property')
                    ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                    ->whereDate('payment_date', $todayDate)
                    ->get();

                $todayExpenses = Expense::whereDate('expense_date', $todayDate)->get();

                foreach ($hourSlots as $slot) {
                    $labels[] = $slot['label'];

                    $slotPayments = $todayPayments->filter(function ($p) use ($slot) {
                        $hour = $p->created_at ? (int) $p->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    });

                    $slotRent = (float) $slotPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $slotLease = (float) $slotPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $slotSales = (float) $slotPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $slotExpense = (float) $todayExpenses->filter(function ($e) use ($slot) {
                        $hour = $e->created_at ? (int) $e->created_at->format('G') : 12;

                        return $hour >= $slot['start'] && $hour <= $slot['end'];
                    })->sum('amount');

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

                    $dayPayments = Payment::with('property')
                        ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                        ->whereDate('payment_date', $dayStr)
                        ->get();

                    $dayRent = (float) $dayPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $dayLease = (float) $dayPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $daySales = (float) $dayPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $dayExpense = (float) Expense::whereDate('expense_date', $dayStr)->sum('amount');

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
                    ['label' => 'Week 1 (1-7)', 'start' => Carbon::create($year, $month, 1)->format('Y-m-d'), 'end' => Carbon::create($year, $month, 7)->format('Y-m-d')],
                    ['label' => 'Week 2 (8-14)', 'start' => Carbon::create($year, $month, 8)->format('Y-m-d'), 'end' => Carbon::create($year, $month, 14)->format('Y-m-d')],
                    ['label' => 'Week 3 (15-21)', 'start' => Carbon::create($year, $month, 15)->format('Y-m-d'), 'end' => Carbon::create($year, $month, 21)->format('Y-m-d')],
                    ['label' => 'Week 4 (22-'.$endOfMonthDay.')', 'start' => Carbon::create($year, $month, 22)->format('Y-m-d'), 'end' => Carbon::now()->endOfMonth()->format('Y-m-d')],
                ];

                foreach ($weeks as $w) {
                    $labels[] = $w['label'];

                    $wPayments = Payment::with('property')
                        ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                        ->whereBetween('payment_date', [$w['start'], $w['end']])
                        ->get();

                    $wRent = (float) $wPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $wLease = (float) $wPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $wSales = (float) $wPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $wExpense = (float) Expense::whereBetween('expense_date', [$w['start'], $w['end']])->sum('amount');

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
                    $mStartDay = $monthCarbon->copy()->startOfMonth()->format('Y-m-d');
                    $mEndDay = $monthCarbon->copy()->endOfMonth()->format('Y-m-d');

                    $mPayments = Payment::with('property')
                        ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                        ->whereBetween('payment_date', [$mStartDay, $mEndDay])
                        ->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $mExpense = (float) Expense::whereBetween('expense_date', [$mStartDay, $mEndDay])->sum('amount');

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
                    $mStartDay = $monthCarbon->copy()->startOfMonth()->format('Y-m-d');
                    $mEndDay = $monthCarbon->copy()->endOfMonth()->format('Y-m-d');

                    $mPayments = Payment::with('property')
                        ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                        ->whereBetween('payment_date', [$mStartDay, $mEndDay])
                        ->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $mExpense = (float) Expense::whereBetween('expense_date', [$mStartDay, $mEndDay])->sum('amount');

                    $mRev = (float) ($mRent + $mLease + $mSales);
                    $rentData[] = $mRent;
                    $leaseData[] = $mLease;
                    $salesData[] = $mSales;
                    $revenueData[] = $mRev;
                    $expenseData[] = $mExpense;
                    $profitData[] = (float) ($mRev - $mExpense);
                }
                break;

            default: // all_time (Past 6 months up to current)
                for ($i = 5; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M Y');
                    $startDay = $month->copy()->startOfMonth()->format('Y-m-d');
                    $endDay = $month->copy()->endOfMonth()->format('Y-m-d');

                    $mPayments = Payment::with('property')
                        ->whereIn('status', ['received', 'paid', 'Received', 'Paid'])
                        ->whereBetween('payment_date', [$startDay, $endDay])
                        ->get();

                    $mRent = (float) $mPayments->filter(fn ($p) => $this->isRentPayment($p))->sum('amount');
                    $mLease = (float) $mPayments->filter(fn ($p) => $this->isLeasePayment($p))->sum('amount');
                    $mSales = (float) $mPayments->filter(fn ($p) => $this->isSalePayment($p))->sum('amount');

                    $mExpense = (float) Expense::whereBetween('expense_date', [$startDay, $endDay])->sum('amount');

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

        return [
            'labels' => $labels,
            'revenue' => $revenueData,
            'expenses' => $expenseData,
            'profit' => $profitData,
            'rent' => $rentData,
            'lease' => $leaseData,
            'sales' => $salesData,
        ];
    }
}
