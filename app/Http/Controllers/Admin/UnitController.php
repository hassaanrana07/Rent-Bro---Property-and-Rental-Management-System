<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::with('property')->latest()->get();

        return view('admin.units.index', compact('units'));
    }

    public function create(Request $request)
    {
        $properties = Property::all();
        $selected_property = $request->property_id;

        return view('admin.units.create', compact('properties', 'selected_property'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_number' => 'required|string|max:50',
            'type' => 'required|string|max:100',
            'rent_amount' => 'required|numeric|min:0|max:999999999999.99',
            'bedrooms' => 'required|integer|min:0|max:100',
            'bathrooms' => 'required|integer|min:0|max:100',
            'sqft' => 'required|integer|min:0|max:1000000',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        Unit::create($request->only([
            'property_id',
            'unit_number',
            'type',
            'rent_amount',
            'bedrooms',
            'bathrooms',
            'sqft',
            'status',
        ]));

        return redirect()->route('admin.units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        $properties = Property::all();

        return view('admin.units.edit', compact('unit', 'properties'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_number' => 'required|string|max:50',
            'type' => 'required|string|max:100',
            'rent_amount' => 'required|numeric|min:0|max:999999999999.99',
            'bedrooms' => 'required|integer|min:0|max:100',
            'bathrooms' => 'required|integer|min:0|max:100',
            'sqft' => 'required|integer|min:0|max:1000000',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $unit->update($request->only([
            'property_id',
            'unit_number',
            'type',
            'rent_amount',
            'bedrooms',
            'bathrooms',
            'sqft',
            'status',
        ]));

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }
}
