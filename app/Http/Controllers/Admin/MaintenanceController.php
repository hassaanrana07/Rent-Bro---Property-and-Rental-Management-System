<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $requests = MaintenanceRequest::with(['unit.property', 'tenant.user'])->latest()->paginate(15);

        return view('admin.maintenance.index', compact('requests'));
    }

    public function create()
    {
        $units = Unit::with('property')->get();
        $tenants = Tenant::with('user')->get();

        return view('admin.maintenance.create', compact('units', 'tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tenant_id' => 'required|exists:tenants,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,completed,on_hold',
        ]);

        MaintenanceRequest::create($request->only([
            'unit_id',
            'tenant_id',
            'title',
            'description',
            'priority',
            'status',
        ]));

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request created successfully.');
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        $units = Unit::with('property')->get();
        $tenants = Tenant::with('user')->get();

        return view('admin.maintenance.edit', ['maintenanceRequest' => $maintenanceRequest, 'units' => $units, 'tenants' => $tenants]);
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tenant_id' => 'required|exists:tenants,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,completed,on_hold',
        ]);

        $maintenanceRequest->update($request->only([
            'unit_id',
            'tenant_id',
            'title',
            'description',
            'priority',
            'status',
        ]));

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request deleted successfully.');
    }
}
