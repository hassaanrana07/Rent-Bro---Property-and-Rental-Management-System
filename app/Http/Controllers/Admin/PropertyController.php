<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::withCount('units')->with('manager')->latest()->get();
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $managers = User::whereHas('role', function ($q) {
            $q->where('slug', 'manager');
        })->orWhereHas('role', function ($q) {
            $q->where('slug', 'admin');
        })->get();

        return view('admin.properties.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            // Unit details
            'rent_amount' => 'nullable|numeric|min:0',
            'sqft' => 'nullable|integer|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
        ]);

        $data = $request->except(['image', 'image_url', 'rent_amount', 'sqft', 'bedrooms', 'bathrooms']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('properties', 'public');
            $data['image'] = Storage::url($path);
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $property = Property::create($data);

        // Auto-create first unit if details are provided
        if ($request->filled('rent_amount')) {
            $property->units()->create([
                'unit_number' => 'Main',
                'rent_amount' => $request->rent_amount,
                'sqft' => $request->sqft ?? 0,
                'bedrooms' => $request->bedrooms ?? 0,
                'bathrooms' => $request->bathrooms ?? 0,
                'status' => 'vacant',
                'type' => 'Apartment' // Default type
            ]);
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
    }

    public function edit(Property $property)
    {
        $managers = User::whereHas('role', function ($q) {
            $q->where('slug', 'manager');
        })->orWhereHas('role', function ($q) {
            $q->where('slug', 'admin');
        })->get();

        return view('admin.properties.edit', compact('property', 'managers'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            // Unit details
            'rent_amount' => 'nullable|numeric|min:0',
            'sqft' => 'nullable|integer|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
        ]);

        $data = $request->except(['image', 'image_url', 'rent_amount', 'sqft', 'bedrooms', 'bathrooms']);

        if ($request->hasFile('image')) {
            // Delete old image if it exists and is not a URL
            if ($property->image && !filter_var($property->image, FILTER_VALIDATE_URL)) {
                $oldPath = str_replace('/storage/', '', $property->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('properties', 'public');
            $data['image'] = Storage::url($path);
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $property->update($data);

        // Update or create first unit
        if ($request->filled('rent_amount')) {
            $unitData = [
                'rent_amount' => $request->rent_amount,
                'sqft' => $request->sqft ?? 0,
                'bedrooms' => $request->bedrooms ?? 0,
                'bathrooms' => $request->bathrooms ?? 0,
            ];

            $mainUnit = $property->units()->where('unit_number', 'Main')->first();
            if ($mainUnit) {
                $mainUnit->update($unitData);
            } else {
                $unitData['unit_number'] = 'Main';
                $unitData['status'] = 'vacant';
                $unitData['type'] = 'Apartment';
                $property->units()->create($unitData);
            }
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        if ($property->image && !filter_var($property->image, FILTER_VALIDATE_URL)) {
            $oldPath = str_replace('/storage/', '', $property->image);
            Storage::disk('public')->delete($oldPath);
        }

        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }
}
