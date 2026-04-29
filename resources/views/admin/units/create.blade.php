@extends('layouts.admin')

@section('title', 'Add Unit')
@section('header', 'Register New Unit')

@section('content')
    <div class="admin-card" style="max-width: 900px; margin: 0 auto;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0;">Unit Details</h3>
        </div>
        <form action="{{ route('admin.units.store') }}" method="POST" style="padding: 24px;">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Property</label>
                    <select name="property_id" required class="admin-input">
                        <option value="">Select Property</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ $selected_property == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Unit Number</label>
                    <input type="text" name="unit_number" required class="admin-input" placeholder="e.g. A-101">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Type</label>
                    <select name="type" required class="admin-input">
                        <option value="apartment">Apartment</option>
                        <option value="studio">Studio</option>
                        <option value="penthouse">Penthouse</option>
                        <option value="villa">Villa</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Monthly Rent ($)</label>
                    <input type="number" name="rent_amount" required class="admin-input" placeholder="50000">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="status" required class="admin-input">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Bedrooms</label>
                    <input type="number" name="bedrooms" required class="admin-input" placeholder="2">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Bathrooms</label>
                    <input type="number" name="bathrooms" required class="admin-input" placeholder="2">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Area (sqft)</label>
                    <input type="number" name="sqft" required class="admin-input" placeholder="1200">
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 30px; display: flex; gap: 20px;">
                <button type="submit" class="btn btn-primary">Create Unit</button>
                <a href="{{ route('admin.units.index') }}" class="btn" style="background: #f0f0f0; color: #333;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
