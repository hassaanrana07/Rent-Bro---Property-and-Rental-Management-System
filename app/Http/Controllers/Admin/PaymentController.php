<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['property', 'receiver', 'lease', 'sale'])->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $properties = Property::orderBy('name')->get();
        $teamMembers = User::where('status', 'active')->orderBy('name')->get();

        return view('admin.payments.create', compact('properties', 'teamMembers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'received_by' => 'nullable|exists:users,id',
            'payer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0|max:999999999999.99',
            'payment_date' => 'required|date',
            'method' => 'required|string|max:50',
            'status' => 'required|string|in:Pending,Received,Paid,Failed,Cancelled,pending,received,paid,failed,cancelled',
            'transaction_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:2000',
        ]);

        $data = $request->only([
            'property_id',
            'received_by',
            'payer_name',
            'amount',
            'payment_date',
            'method',
            'status',
            'transaction_id',
            'notes',
        ]);

        // Auto-generate official transaction reference if empty
        if (empty($data['transaction_id'])) {
            $data['transaction_id'] = 'RCPT-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -5));
        }

        $created = Payment::create($data);

        AuditLog::record(
            'payment_create',
            'Logged payment receipt '.$created->transaction_id.' for PKR '.number_format($created->amount).' from '.$created->payer_name,
            'Payment',
            $created->id,
            null,
            $created->toArray()
        );

        return redirect()->route('admin.payments.index')->with('success', 'Payment logged successfully.');
    }

    public function edit(Payment $payment)
    {
        $properties = Property::orderBy('name')->get();
        $teamMembers = User::where('status', 'active')->orderBy('name')->get();

        return view('admin.payments.edit', compact('payment', 'properties', 'teamMembers'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'received_by' => 'nullable|exists:users,id',
            'payer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0|max:999999999999.99',
            'payment_date' => 'required|date',
            'method' => 'required|string|max:50',
            'status' => 'required|string|in:Pending,Received,Paid,Failed,Cancelled,pending,received,paid,failed,cancelled',
            'transaction_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:2000',
        ]);

        $oldData = $payment->toArray();
        $payment->update($request->only([
            'property_id',
            'received_by',
            'payer_name',
            'amount',
            'payment_date',
            'method',
            'status',
            'transaction_id',
            'notes',
        ]));

        AuditLog::record(
            'payment_update',
            'Updated payment record '.$payment->transaction_id.' (PKR '.number_format($payment->amount).')',
            'Payment',
            $payment->id,
            $oldData,
            $payment->toArray()
        );

        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $oldData = $payment->toArray();
        $payment->delete();

        AuditLog::record(
            'payment_delete',
            'Deleted payment record '.$oldData['transaction_id'].' (PKR '.number_format($oldData['amount']).')',
            'Payment',
            $oldData['id'] ?? null,
            $oldData
        );

        return redirect()->route('admin.payments.index')->with('success', 'Payment record deleted.');
    }

    public function receipt(Payment $payment)
    {
        $payment->load([
            'property',
            'receiver',
            'sale.property',
            'sale.manager',
            'lease.unit.property',
            'lease.tenant.user',
        ]);

        $property = $payment->property
            ?? $payment->sale?->property
            ?? $payment->lease?->unit?->property;

        $sale = $payment->sale;
        $manager = $payment->receiver ?? $payment->sale?->manager;

        // Authoritative buyer details
        $buyerName = $payment->payer_name
            ?: ($payment->sale?->buyer_name ?? ($payment->lease?->tenant?->user?->name ?? 'Verified Client'));
        $buyerEmail = $payment->sale?->buyer_email ?: ($payment->lease?->tenant?->user?->email ?? null);
        $buyerPhone = $payment->sale?->buyer_phone ?: ($payment->lease?->tenant?->user?->phone ?? null);

        // Authoritative financial calculations
        $saleAmount = $sale ? (float) $sale->final_sale_price : (float) $payment->amount;
        $amountPaid = (float) $payment->amount;
        $remainingBalance = $sale ? max(0, $saleAmount - $amountPaid) : 0.0;

        $receiptNumber = $payment->transaction_id ?: 'RCPT-'.sprintf('%06d', $payment->id);
        $propertyName = $property?->name ?? 'Real Estate Asset';

        // Sanitize for operating system file safety (Windows, Linux, macOS)
        $cleanPropName = preg_replace('/[\\\\\/:\*\?"<>\|]/', '-', $propertyName);
        $cleanPropName = preg_replace('/\s+/', ' ', trim($cleanPropName));
        $cleanReceiptNo = preg_replace('/[\\\\\/:\*\?"<>\|]/', '-', $receiptNumber);
        $cleanReceiptNo = preg_replace('/\s+/', ' ', trim($cleanReceiptNo));

        if (strtolower((string) request('format')) === 'csv') {
            $headers = ['Receipt #', 'Property Name', 'Buyer / Payer Name', 'Buyer Email', 'Buyer Phone', 'Sale Price (PKR)', 'Amount Paid (PKR)', 'Remaining Balance (PKR)', 'Payment Method', 'Payment Status', 'Payment Date', 'Settlement Officer', 'Notes'];
            $rows = [[
                $receiptNumber,
                $propertyName,
                $buyerName,
                $buyerEmail ?: '-',
                $buyerPhone ?: '-',
                number_format($saleAmount, 2, '.', ''),
                number_format($amountPaid, 2, '.', ''),
                number_format($remainingBalance, 2, '.', ''),
                $payment->method,
                $payment->status,
                $payment->payment_date ? date('Y-m-d', strtotime((string) $payment->payment_date)) : '-',
                $manager->name ?? 'Accounts Desk',
                $payment->notes ?: '-',
            ]];

            return app(ReportService::class)->exportCsv("RentBro_Receipt_{$cleanReceiptNo}.csv", $headers, $rows);
        }

        $pdfFilename = "RentBro - {$cleanPropName} - Sale Receipt - {$cleanReceiptNo}.pdf";

        return view('admin.payments.receipt', compact(
            'payment',
            'property',
            'sale',
            'manager',
            'buyerName',
            'buyerEmail',
            'buyerPhone',
            'saleAmount',
            'amountPaid',
            'remainingBalance',
            'receiptNumber',
            'pdfFilename'
        ));
    }

    /**
     * Bulk receipts report generation (single combined PDF or CSV).
     */
    public function bulkReceipts(Request $request)
    {
        $query = Payment::with([
            'property',
            'receiver',
            'sale.property',
            'sale.manager',
            'lease.unit.property',
            'lease.tenant.user',
        ]);

        if ($request->filled('ids')) {
            $ids = is_array($request->ids) ? $request->ids : explode(',', (string) $request->ids);
            $ids = array_filter(array_map('trim', $ids));
            if (! empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        $payments = $query->latest('payment_date')->latest('id')->get();
        $format = strtolower((string) $request->query('format', 'pdf'));

        // Prepare structured data for each receipt
        $receiptData = $payments->map(function ($payment) {
            $property = $payment->property
                ?? $payment->sale?->property
                ?? $payment->lease?->unit?->property;

            $sale = $payment->sale;
            $manager = $payment->receiver ?? $payment->sale?->manager;

            $buyerName = $payment->payer_name
                ?: ($payment->sale?->buyer_name ?? ($payment->lease?->tenant?->user?->name ?? 'Verified Client'));
            $buyerEmail = $payment->sale?->buyer_email ?: ($payment->lease?->tenant?->user?->email ?? null);
            $buyerPhone = $payment->sale?->buyer_phone ?: ($payment->lease?->tenant?->user?->phone ?? null);

            $saleAmount = $sale ? (float) $sale->final_sale_price : (float) $payment->amount;
            $amountPaid = (float) $payment->amount;
            $remainingBalance = $sale ? max(0, $saleAmount - $amountPaid) : 0.0;
            $receiptNumber = $payment->transaction_id ?: 'RCPT-'.sprintf('%06d', $payment->id);

            return [
                'payment' => $payment,
                'property' => $property,
                'sale' => $sale,
                'manager' => $manager,
                'buyerName' => $buyerName,
                'buyerEmail' => $buyerEmail,
                'buyerPhone' => $buyerPhone,
                'saleAmount' => $saleAmount,
                'amountPaid' => $amountPaid,
                'remainingBalance' => $remainingBalance,
                'receiptNumber' => $receiptNumber,
            ];
        });

        if ($format === 'csv') {
            $headers = ['Receipt #', 'Property Name', 'Buyer / Payer', 'Agreed Price (PKR)', 'Amount Paid (PKR)', 'Remaining Balance (PKR)', 'Payment Method', 'Payment Status', 'Payment Date', 'Settlement Officer', 'Notes'];
            $rows = $receiptData->map(function ($r) {
                return [
                    $r['receiptNumber'],
                    $r['property']->name ?? 'Real Estate Asset',
                    $r['buyerName'],
                    number_format($r['saleAmount'], 2, '.', ''),
                    number_format($r['amountPaid'], 2, '.', ''),
                    number_format($r['remainingBalance'], 2, '.', ''),
                    $r['payment']->method,
                    $r['payment']->status,
                    $r['payment']->payment_date ? date('Y-m-d', strtotime((string) $r['payment']->payment_date)) : '-',
                    $r['manager']->name ?? 'Accounts Desk',
                    $r['payment']->notes ?: '-',
                ];
            });

            return app(ReportService::class)->exportCsv('RentBro_Bulk_Receipts_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        $pdfFilename = 'RentBro - Combined Official Receipts ('.$receiptData->count().' Transactions) - '.date('Y-m-d').'.pdf';

        return view('admin.payments.bulk_receipts', compact('receiptData', 'pdfFilename'));
    }
}
