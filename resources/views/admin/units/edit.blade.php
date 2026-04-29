@extends('layouts.admin')

@section('title', 'Edit Unit')
@section('header', 'Modify Unit: ' . $unit->unit_number)

@section('content')
    <div class="admin-card" style="max-width: 900px; margin: 0 auto;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0;">Unit Details</h3>
        </div>
        <form action="{{ route('admin.units.update', $unit->id) }}" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Property</label>
                    <select name="property_id" required class="admin-input">
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ $unit->property_id == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Unit Number</label>
                    <input type="text" name="unit_number" value="{{ $unit->unit_number }}" required class="admin-input">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Type</label>
                    <select name="type" required class="admin-input">
                        <option value="apartment" {{ $unit->type == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="studio" {{ $unit->type == 'studio' ? 'selected' : '' }}>Studio</option>
                        <option value="penthouse" {{ $unit->type == 'penthouse' ? 'selected' : '' }}>Penthouse</option>
                        <option value="villa" {{ $unit->type == 'villa' ? 'selected' : '' }}>Villa</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Monthly Rent ($)</label>
                    <input type="number" name="rent_amount" value="{{ $unit->rent_amount }}" required class="admin-input">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" required class="admin-input">
                        <option value="available" {{ $unit->status == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="occupied" {{ $unit->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                        <option value="maintenance" {{ $unit->status == 'maintenance' ? 'selected' : '' }}>Maintenance
                        </option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Bedrooms</label>
                    <input type="number" name="bedrooms" value="{{ $unit->bedrooms }}" required class="admin-input">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Bathrooms</label>
                    <input type="number" name="bathrooms" value="{{ $unit->bathrooms }}" required class="admin-input">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Area (sqft)</label>
                    <input type="number" name="sqft" value="{{ $unit->sqft }}" required class="admin-input">
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 30px; display: flex; gap: 20px;">
                <button type="submit" class="btn btn-primary">Update Unit</button>
                <a href="{{ route('admin.units.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
