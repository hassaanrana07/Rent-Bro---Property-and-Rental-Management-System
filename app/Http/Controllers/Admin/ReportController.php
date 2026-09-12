<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Reports Hub / Direct access to Sale Revenue Analysis.
     */
    public function index(Request $request)
    {
        return $this->salesRevenue($request);
    }

    /**
     * Advance Sale Revenue Analysis.
     */
    public function salesRevenue(Request $request)
    {
        $sales = Sale::with(['property', 'manager', 'payments'])->latest('sale_date')->get();

        $totalSalesCount = $sales->count();
        $totalSaleRevenue = (float) $sales->sum('final_sale_price');
        $averageSalePrice = $totalSalesCount > 0 ? ($totalSaleRevenue / $totalSalesCount) : 0.0;

        // Calculate settled vs outstanding amounts
        $totalAmountCollected = (float) Payment::whereNotNull('sale_id')->where('status', 'Received')->sum('amount');
        if ($totalAmountCollected === 0.0) {
            // Fallback to payments attached to sales
            $totalAmountCollected = (float) $sales->flatMap->payments->where('status', 'Received')->sum('amount');
        }
        $totalOutstandingAmount = max(0.0, $totalSaleRevenue - $totalAmountCollected);

        // Completed sales (where total paid >= sale price or marked received)
        $completedSalesCount = $sales->filter(function ($s) {
            $paid = (float) $s->payments->where('status', 'Received')->sum('amount');

            return $paid >= (float) $s->final_sale_price;
        })->count();

        // Revenue by Property
        $propertyRevenue = $sales->groupBy('property_id')->map(function ($group) {
            $prop = $group->first()->property;
            $revenue = (float) $group->sum('final_sale_price');
            $collected = (float) $group->flatMap->payments->where('status', 'Received')->sum('amount');
            $outstanding = max(0.0, $revenue - $collected);

            return [
                'property_id' => $prop?->id,
                'property_name' => $prop?->name ?? 'Real Estate Asset',
                'city' => $prop?->city ?? 'N/A',
                'category' => $prop?->category ?? 'Estate',
                'sales_count' => $group->count(),
                'total_revenue' => $revenue,
                'collected' => $collected,
                'outstanding' => $outstanding,
            ];
        })->values();

        // Revenue by Time Period (Monthly)
        $monthlyTrend = $sales->groupBy(function ($s) {
            return $s->sale_date ? $s->sale_date->format('Y-m') : date('Y-m');
        })->map(function ($group, $month) {
            return [
                'month' => $month,
                'month_label' => date('M Y', strtotime($month.'-01')),
                'count' => $group->count(),
                'revenue' => (float) $group->sum('final_sale_price'),
            ];
        })->sortKeys()->values();

        // Check if report download was requested
        $format = strtolower((string) $request->query('format'));

        if ($format === 'csv') {
            $headers = ['Property Name', 'City', 'Category', 'Deals Closed', 'Agreed Revenue (PKR)', 'Collected (PKR)', 'Outstanding Balance (PKR)'];
            $rows = $propertyRevenue->map(function ($item) {
                return [
                    $item['property_name'],
                    $item['city'],
                    $item['category'],
                    $item['sales_count'],
                    number_format($item['total_revenue'], 2, '.', ''),
                    number_format($item['collected'], 2, '.', ''),
                    number_format($item['outstanding'], 2, '.', ''),
                ];
            });

            return $this->reportService->exportCsv('RentBro_Sale_Revenue_Analysis_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        if ($format === 'pdf') {
            $pdfFilename = 'RentBro - Sale Revenue Analysis - '.date('Y-m-d').'.pdf';

            return view('admin.reports.revenue_pdf', compact(
                'totalSalesCount',
                'totalSaleRevenue',
                'averageSalePrice',
                'totalAmountCollected',
                'totalOutstandingAmount',
                'completedSalesCount',
                'propertyRevenue',
                'monthlyTrend',
                'pdfFilename'
            ));
        }

        return view('admin.sales.analytics', compact(
            'sales',
            'totalSalesCount',
            'totalSaleRevenue',
            'averageSalePrice',
            'totalAmountCollected',
            'totalOutstandingAmount',
            'completedSalesCount',
            'propertyRevenue',
            'monthlyTrend'
        ));
    }

    /**
     * Export Property Reports (Individual or Bulk).
     */
    public function exportProperties(Request $request)
    {
        $query = Property::with(['manager', 'latestSale']);

        if ($request->filled('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', (string) $request->ids);
            $ids = array_filter(array_map('trim', $ids));
            if (! empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        $properties = $query->latest('id')->get();
        $format = strtolower((string) $request->query('format', 'pdf'));

        if ($format === 'csv') {
            $headers = [
                'Property ID',
                'Estate Name',
                'Category',
                'Type',
                'Status',
                'Sale Price (PKR)',
                'Rent Price (PKR)',
                'Area Scale',
                'Bedrooms',
                'Bathrooms',
                'City',
                'Locality',
                'Address',
                'Assigned Manager',
                'Created At',
            ];

            $rows = $properties->map(function ($p) {
                return [
                    '#PRP-'.sprintf('%04d', $p->id),
                    $p->name,
                    $p->category,
                    $p->type,
                    ucfirst(str_replace('_', ' ', $p->status)),
                    $p->price ?: 0,
                    $p->rent_price ?: 0,
                    $p->formatted_area,
                    $p->bedrooms ?: '-',
                    $p->bathrooms ?: '-',
                    $p->city,
                    $p->locality ?: '-',
                    $p->address,
                    $p->manager->name ?? 'Unassigned',
                    $p->created_at?->format('Y-m-d H:i') ?? '-',
                ];
            });

            return $this->reportService->exportCsv('RentBro_Properties_Report_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        $pdfFilename = $properties->count() === 1
            ? 'RentBro - '.$this->reportService->sanitizeFilename($properties->first()->name).' - Report - '.date('Y-m-d').'.pdf'
            : 'RentBro - Portfolio Properties Report ('.$properties->count().' Assets) - '.date('Y-m-d').'.pdf';

        return view('admin.reports.properties_report', compact('properties', 'pdfFilename'));
    }

    /**
     * Export Sale Reports (Individual or Bulk).
     */
    public function exportSales(Request $request)
    {
        $query = Sale::with(['property', 'manager', 'payment', 'payments']);

        if ($request->filled('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', (string) $request->ids);
            $ids = array_filter(array_map('trim', $ids));
            if (! empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        $sales = $query->latest('sale_date')->latest('id')->get();
        $format = strtolower((string) $request->query('format', 'pdf'));

        if ($format === 'csv') {
            $headers = [
                'Sale ID',
                'Property Reference',
                'Property Name',
                'Buyer Name',
                'Buyer Email',
                'Buyer Phone',
                'Agreed Sale Price (PKR)',
                'Amount Paid (PKR)',
                'Remaining Balance (PKR)',
                'Payment Method',
                'Payment Status',
                'Sale Date',
                'Settlement Officer',
                'Transaction Reference',
            ];

            $rows = $sales->map(function ($s) {
                $paid = (float) $s->payments->where('status', 'Received')->sum('amount');
                if ($paid === 0.0 && $s->payment) {
                    $paid = (float) $s->payment->amount;
                }
                $balance = max(0.0, (float) $s->final_sale_price - $paid);

                return [
                    '#SALE-'.sprintf('%04d', $s->id),
                    '#PRP-'.sprintf('%04d', $s->property_id),
                    $s->property->name ?? 'Real Estate Asset',
                    $s->buyer_name,
                    $s->buyer_email,
                    $s->buyer_phone,
                    number_format($s->final_sale_price, 2, '.', ''),
                    number_format($paid, 2, '.', ''),
                    number_format($balance, 2, '.', ''),
                    $s->payment->method ?? 'Bank Transfer',
                    $s->payment->status ?? ($balance <= 0 ? 'Received' : 'Partial'),
                    $s->sale_date?->format('Y-m-d') ?? '-',
                    $s->manager->name ?? 'Self-Managed',
                    $s->payment->transaction_id ?? ('RCPT-'.date('Ymd', strtotime((string) $s->sale_date)).'-'.sprintf('%05d', $s->id)),
                ];
            });

            return $this->reportService->exportCsv('RentBro_Sales_Report_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        $pdfFilename = $sales->count() === 1
            ? 'RentBro - Sale Report - #'.sprintf('%04d', $sales->first()->id).' - '.date('Y-m-d').'.pdf'
            : 'RentBro - Sales Performance Report ('.$sales->count().' Records) - '.date('Y-m-d').'.pdf';

        return view('admin.reports.sales_report', compact('sales', 'pdfFilename'));
    }

    /**
     * Export Payment History Reports (Individual or Bulk).
     */
    public function exportPayments(Request $request)
    {
        $query = Payment::with(['property', 'receiver', 'sale.property', 'lease']);

        if ($request->filled('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', (string) $request->ids);
            $ids = array_filter(array_map('trim', $ids));
            if (! empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        $payments = $query->latest('payment_date')->latest('id')->get();
        $format = strtolower((string) $request->query('format', 'pdf'));

        if ($format === 'csv') {
            $headers = [
                'Payment ID',
                'Transaction / Receipt #',
                'Property Name',
                'Payer Name',
                'Type',
                'Amount (PKR)',
                'Payment Date',
                'Payment Method',
                'Status',
                'Settlement Officer',
                'Notes',
            ];

            $rows = $payments->map(function ($p) {
                $propName = $p->property->name ?? ($p->sale->property->name ?? 'Real Estate Asset');
                $type = $p->sale_id ? 'Property Sale Settlement' : ($p->lease_id ? 'Lease Payment' : 'General Payment');

                return [
                    '#PAY-'.sprintf('%05d', $p->id),
                    $p->transaction_id ?: 'RCPT-'.sprintf('%06d', $p->id),
                    $propName,
                    $p->payer_name,
                    $type,
                    number_format($p->amount, 2, '.', ''),
                    $p->payment_date ? date('Y-m-d', strtotime((string) $p->payment_date)) : '-',
                    $p->method,
                    $p->status,
                    $p->receiver->name ?? 'Accounts Desk',
                    $p->notes ?: '-',
                ];
            });

            return $this->reportService->exportCsv('RentBro_Payments_Report_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        $pdfFilename = $payments->count() === 1
            ? 'RentBro - Payment Ledger - #'.sprintf('%05d', $payments->first()->id).' - '.date('Y-m-d').'.pdf'
            : 'RentBro - Payment History Report ('.$payments->count().' Records) - '.date('Y-m-d').'.pdf';

        return view('admin.reports.payments_report', compact('payments', 'pdfFilename'));
    }
}
