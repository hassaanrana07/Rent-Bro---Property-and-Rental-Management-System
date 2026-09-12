<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['property', 'manager', 'payment'])->latest('sale_date')->latest('id')->paginate(15);

        $totalSalesCount = Sale::count();
        $totalSalesVolume = Sale::sum('final_sale_price');
        $averageSalePrice = $totalSalesCount > 0 ? ($totalSalesVolume / $totalSalesCount) : 0;

        return view('admin.sales.index', compact(
            'sales',
            'totalSalesCount',
            'totalSalesVolume',
            'averageSalePrice'
        ));
    }

    public function create(Request $request)
    {
        $selectedPropertyId = $request->query('property_id');
        $properties = Property::orderBy('name')->get();
        $managers = User::where('status', 'active')->get();

        return view('admin.sales.create', compact('properties', 'managers', 'selectedPropertyId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'buyer_name' => 'required|string|max:255',
            'buyer_email' => 'required|email|max:255',
            'buyer_phone' => ['required', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
            'final_sale_price' => 'required|numeric|min:0|max:999999999999.99',
            'sale_date' => 'required|date',
            'manager_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
            'payment_amount' => 'nullable|numeric|min:0|max:999999999999.99',
            'payment_method' => 'nullable|string|max:50',
            'payment_status' => 'nullable|string|in:Pending,Received,Paid,Failed,Cancelled,pending,received,paid,failed,cancelled',
            'transaction_id' => 'nullable|string|max:100',
            'payment_date' => 'nullable|date',
            'document' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:10240',
        ]);

        return DB::transaction(function () use ($request) {
            $property = Property::findOrFail($request->property_id);

            if (in_array(strtolower($property->status), ['sold'])) {
                return back()->withErrors(['property_id' => 'This property is already recorded as Sold.'])->withInput();
            }

            // Preserve the original listed price from the property record
            $originalPrice = (float) ($property->price > 0 ? $property->price : $request->final_sale_price);

            // Optional Supporting PDF Document Pre-Validation
            if ($request->hasFile('document')) {
                $docFile = $request->file('document');
                $realMime = $docFile->getMimeType();
                $isPdfMagic = false;
                if (file_exists($docFile->getRealPath())) {
                    $header = file_get_contents($docFile->getRealPath(), false, null, 0, 5);
                    $isPdfMagic = ($header === '%PDF-');
                }

                if (! $docFile->isValid() || $realMime !== 'application/pdf' || ! $isPdfMagic) {
                    return back()->withErrors(['document' => 'The uploaded document is corrupted or not a valid PDF file.'])->withInput();
                }
            }

            $sale = Sale::create([
                'property_id' => $property->id,
                'manager_id' => $request->manager_id ?: $property->manager_id,
                'original_price' => $originalPrice,
                'final_sale_price' => $request->final_sale_price,
                'sale_date' => $request->sale_date,
                'buyer_name' => $request->buyer_name,
                'buyer_email' => $request->buyer_email,
                'buyer_phone' => $request->buyer_phone,
                'notes' => $request->notes,
            ]);

            // Change property's status to Sold (preserves the property in DB, removes from available listings)
            $property->update(['status' => 'Sold']);

            // Optional Supporting PDF Document Upload (Stored in private isolated storage outside web root)
            if ($request->hasFile('document')) {
                $docFile = $request->file('document');
                $safeFilename = Str::uuid()->toString().'.pdf';
                $cleanOriginalName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $docFile->getClientOriginalName());
                $docPath = $docFile->storeAs('documents/sales', $safeFilename, 'local');
                Document::create([
                    'title' => 'Sale Agreement #SALE-'.sprintf('%04d', $sale->id).' Document',
                    'filename' => $cleanOriginalName,
                    'file_path' => $docPath,
                    'file_type' => 'application/pdf',
                    'file_size' => $docFile->getSize(),
                    'document_type' => 'Sale Contract',
                    'documentable_type' => Sale::class,
                    'documentable_id' => $sale->id,
                    'uploaded_by_admin_id' => auth('admin')->id(),
                ]);
            }

            // Authoritatively record the payment in Payment History
            $paymentAmount = $request->filled('payment_amount') ? (float) $request->payment_amount : (float) $sale->final_sale_price;
            $paymentDate = $request->filled('payment_date') ? $request->payment_date : $sale->sale_date;
            $paymentMethod = $request->payment_method ?: 'Bank Transfer';
            $paymentStatus = $request->payment_status ?: 'Received';
            $transactionId = $request->transaction_id ?: 'RCPT-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -5));

            $payment = Payment::create([
                'sale_id' => $sale->id,
                'property_id' => $property->id,
                'received_by' => $sale->manager_id,
                'payer_name' => $sale->buyer_name,
                'amount' => $paymentAmount,
                'payment_date' => $paymentDate,
                'method' => $paymentMethod,
                'status' => $paymentStatus,
                'transaction_id' => $transactionId,
                'notes' => 'Property Sale Settlement: '.$property->name.($request->notes ? ' — '.$request->notes : ''),
            ]);

            AuditLog::record(
                'sale_create',
                'Closed sale deal for '.$property->name.' to '.$sale->buyer_name.' for PKR '.number_format($sale->final_sale_price),
                'Sale',
                $sale->id,
                null,
                $sale->toArray()
            );

            return redirect()->route('admin.sales.index')->with('success', 'Sale record created successfully for '.$property->name.' and payment settlement logged in Payment History.');
        });
    }

    public function show(Sale $sale)
    {
        $sale->load(['property', 'manager', 'payment', 'payments', 'document', 'documents']);

        return view('admin.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load(['property', 'manager', 'payment', 'documents']);
        $properties = Property::orderBy('name')->get();
        $managers = User::where('status', 'active')->get();

        return view('admin.sales.edit', compact('sale', 'properties', 'managers'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'buyer_name' => 'required|string|max:255',
            'buyer_email' => 'required|email|max:255',
            'buyer_phone' => ['required', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
            'final_sale_price' => 'required|numeric|min:0|max:999999999999.99',
            'sale_date' => 'required|date',
            'manager_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
            'document' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:10240',
        ]);

        return DB::transaction(function () use ($request, $sale) {
            $oldData = $sale->toArray();

            // Optional Supporting PDF Document Pre-Validation
            if ($request->hasFile('document')) {
                $docFile = $request->file('document');
                $realMime = $docFile->getMimeType();
                $isPdfMagic = false;
                if (file_exists($docFile->getRealPath())) {
                    $header = file_get_contents($docFile->getRealPath(), false, null, 0, 5);
                    $isPdfMagic = ($header === '%PDF-');
                }

                if (! $docFile->isValid() || $realMime !== 'application/pdf' || ! $isPdfMagic) {
                    return back()->withErrors(['document' => 'The uploaded document is corrupted or not a valid PDF file.'])->withInput();
                }
            }

            $sale->update([
                'manager_id' => $request->manager_id ?: $sale->manager_id,
                'final_sale_price' => $request->final_sale_price,
                'sale_date' => $request->sale_date,
                'buyer_name' => $request->buyer_name,
                'buyer_email' => $request->buyer_email,
                'buyer_phone' => $request->buyer_phone,
                'notes' => $request->notes,
            ]);

            // Synchronize associated payment amount if present
            $payment = Payment::where('sale_id', $sale->id)->first();
            if ($payment) {
                $payment->update([
                    'amount' => $sale->final_sale_price,
                    'payment_date' => $sale->sale_date,
                    'payer_name' => $sale->buyer_name,
                    'received_by' => $sale->manager_id,
                ]);
            }

            // Optional new document upload (Stored in private isolated storage outside web root)
            if ($request->hasFile('document')) {
                $docFile = $request->file('document');
                $safeFilename = Str::uuid()->toString().'.pdf';
                $cleanOriginalName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $docFile->getClientOriginalName());
                $docPath = $docFile->storeAs('documents/sales', $safeFilename, 'local');
                Document::create([
                    'title' => 'Sale Agreement #SALE-'.sprintf('%04d', $sale->id).' Document',
                    'filename' => $cleanOriginalName,
                    'file_path' => $docPath,
                    'file_type' => 'application/pdf',
                    'file_size' => $docFile->getSize(),
                    'document_type' => 'Sale Contract',
                    'documentable_type' => Sale::class,
                    'documentable_id' => $sale->id,
                    'uploaded_by_admin_id' => auth('admin')->id(),
                ]);
            }

            AuditLog::record(
                'sale_update',
                'Updated sale record #SALE-'.sprintf('%04d', $sale->id).' (PKR '.number_format($sale->final_sale_price).')',
                'Sale',
                $sale->id,
                $oldData,
                $sale->toArray()
            );

            return redirect()->route('admin.sales.index')->with('success', 'Sale record updated successfully.');
        });
    }

    public function destroy(Sale $sale)
    {
        return DB::transaction(function () use ($sale) {
            $oldData = $sale->toArray();
            $property = $sale->property;

            // Revert property status to available
            if ($property && strtolower($property->status) === 'sold') {
                $property->update(['status' => 'available']);
            }

            // Delete associated payments to prevent orphan records
            Payment::where('sale_id', $sale->id)->delete();

            // Delete associated documents
            $sale->documents()->delete();

            $sale->delete();

            AuditLog::record(
                'sale_delete',
                'Cancelled and deleted sale deal for '.($property->name ?? 'Property').' (PKR '.number_format($oldData['final_sale_price'] ?? 0).')',
                'Sale',
                $oldData['id'] ?? null,
                $oldData
            );

            return redirect()->route('admin.sales.index')->with('success', 'Sale record deleted and property restored to Available.');
        });
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['property', 'manager', 'payment']);
        $payment = $sale->payment;

        if (! $payment) {
            $payment = Payment::where('sale_id', $sale->id)->first()
                ?? Payment::where('property_id', $sale->property_id)->where('payer_name', $sale->buyer_name)->first();
        }

        if (! $payment) {
            $payment = Payment::create([
                'sale_id' => $sale->id,
                'property_id' => $sale->property_id,
                'received_by' => $sale->manager_id,
                'payer_name' => $sale->buyer_name,
                'amount' => $sale->final_sale_price,
                'payment_date' => $sale->sale_date,
                'method' => 'Bank Transfer',
                'status' => 'Received',
                'transaction_id' => 'RCPT-'.date('Ymd', strtotime($sale->sale_date)).'-'.sprintf('%05d', $sale->id),
                'notes' => 'Property Sale Settlement: '.($sale->property->name ?? 'Real Estate Asset'),
            ]);
        }

        return redirect()->route('admin.payments.receipt', $payment->id);
    }
}
