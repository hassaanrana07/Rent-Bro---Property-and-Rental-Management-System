<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'properties' => Property::count(),
            'units' => Unit::count(),
            'tenants' => Tenant::count(),
            'payments' => Payment::where('status', 'paid')->sum('amount'),
            'maintenance' => MaintenanceRequest::where('status', 'open')->count(),
            'inquiries' => Inquiry::where('status', 'new')->count(),
        ];

        $latest_inquiries = Inquiry::latest()->take(5)->get();
        $recent_payments = Payment::with('lease.tenant.user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest_inquiries', 'recent_payments'));
    }
}
