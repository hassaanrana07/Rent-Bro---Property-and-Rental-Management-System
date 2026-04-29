<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\Property;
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
            'unit_number' => 'required|string',
            'type' => 'required|string',
            'rent_amount' => 'required|numeric',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'sqft' => 'required|integer',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        Unit::create($request->all());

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
            'unit_number' => 'required|string',
            'type' => 'required|string',
            'rent_amount' => 'required|numeric',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'sqft' => 'required|integer',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $unit->update($request->all());

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }
}
