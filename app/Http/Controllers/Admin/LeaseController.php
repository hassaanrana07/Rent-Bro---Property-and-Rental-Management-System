<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function index()
    {
        $leases = Lease::with(['tenant.user', 'unit.property'])->latest()->paginate(15);

        return view('admin.leases.index', compact('leases'));
    }

    public function create()
    {
        $tenants = Tenant::with('user')->get();
        $units = Unit::with('property')->where('status', 'vacant')->get();

        return view('admin.leases.create', compact('tenants', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'unit_id' => 'required|exists:units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0|max:999999999999.99',
            'deposit_amount' => 'required|numeric|min:0|max:999999999999.99',
            'status' => 'required|in:active,pending,ended,terminated',
        ]);

        $lease = Lease::create($request->only([
            'tenant_id',
            'unit_id',
            'start_date',
            'end_date',
            'monthly_rent',
            'deposit_amount',
            'status',
        ]));

        // Update unit status to occupied if lease is active
        if ($request->status === 'active') {
            Unit::where('id', $request->unit_id)->update(['status' => 'occupied']);
        }

        return redirect()->route('admin.leases.index')->with('success', 'Lease created successfully.');
    }

    public function edit(Lease $lease)
    {
        $tenants = Tenant::with('user')->get();
        $units = Unit::with('property')->get();

        return view('admin.leases.edit', compact('lease', 'tenants', 'units'));
    }

    public function update(Request $request, Lease $lease)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'unit_id' => 'required|exists:units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0|max:999999999999.99',
            'deposit_amount' => 'required|numeric|min:0|max:999999999999.99',
            'status' => 'required|in:active,pending,ended,terminated',
        ]);

        $lease->update($request->only([
            'tenant_id',
            'unit_id',
            'start_date',
            'end_date',
            'monthly_rent',
            'deposit_amount',
            'status',
        ]));

        // Update unit status logic
        if ($lease->status === 'active') {
            $lease->unit->update(['status' => 'occupied']);
        } elseif (in_array($lease->status, ['ended', 'terminated'])) {
            $lease->unit->update(['status' => 'vacant']);
        }

        return redirect()->route('admin.leases.index')->with('success', 'Lease updated successfully.');
    }

    public function destroy(Lease $lease)
    {
        $unit = $lease->unit;
        $lease->delete();
        $unit->update(['status' => 'vacant']);

        return redirect()->route('admin.leases.index')->with('success', 'Lease deleted successfully.');
    }
}
