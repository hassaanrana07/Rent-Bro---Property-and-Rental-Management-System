<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Inquiry;
use App\Models\Purchase;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::guard('web')->user();
        $user->load('role');

        // My Properties (Leased/Rented)
        $myProperties = collect();
        if ($user->hasRole('tenant')) {
            $user->load('tenantProfile.leases.unit.property');
            if ($user->tenantProfile) {
                foreach ($user->tenantProfile->leases as $lease) {
                    if ($lease->unit && $lease->unit->property) {
                        $myProperties->push($lease->unit->property);
                    }
                }
            }
        }
        $myProperties = $myProperties->unique('id');

        // Interested Properties (Inquiries)
        $interestedProperties = Inquiry::where('user_id', $user->id)
            ->with('property')
            ->latest()
            ->get();

        // Purchased Properties
        $purchasedProperties = Purchase::where('user_id', $user->id)
            ->with('property')
            ->latest()
            ->get();

        return view('user.profile', compact('user', 'myProperties', 'interestedProperties', 'purchasedProperties'));
    }

    public function downloadSummary($id = null)
    {
        $user = Auth::guard('web')->user();
        
        if ($id) {
            $purchase = Purchase::where('user_id', $user->id)->where('id', $id)->with('property')->firstOrFail();
            $properties = collect([$purchase->property]);
        } else {
            $properties = Purchase::where('user_id', $user->id)->with('property')->get()->pluck('property');
        }

        // In a real app, use a PDF library like dompdf
        // For now, return a view that looks like a PDF summary
        return view('user.summary', compact('user', 'properties'));
    }

    public function edit()
    {
        $user = Auth::guard('web')->user();
        return view('user.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
