@extends('layouts.admin')

@section('title', 'Add Property')
@section('header', 'Register New Property')

@section('content')
    <div class="admin-card" style="max-width: 900px; margin: 0 auto;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0;">Property Details</h3>
        </div>
        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data"
            style="padding: 24px;">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Property Name</label>
                    <input type="text" name="name" required class="admin-input" placeholder="e.g. Skyline Apartments"
                        value="{{ old('name') }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Assign Manager</label>
                    <select name="manager_id" required class="admin-input">
                        <option value="">Select a Manager</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }} ({{ $manager->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Address</label>
                <input type="text" name="address" required class="admin-input"
                    placeholder="Street address, building name..." value="{{ old('address') }}">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">City</label>
                    <input type="text" name="city" required class="admin-input" placeholder="e.g. Lahore"
                        value="{{ old('city') }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">State/Province</label>
                    <input type="text" name="state" required class="admin-input" placeholder="e.g. Punjab"
                        value="{{ old('state') }}">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">ZIP/Postal Code</label>
                    <input type="text" name="zip" required class="admin-input" placeholder="e.g. 54000"
                        value="{{ old('zip') }}">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Description</label>
                <textarea name="description" rows="5" class="admin-input"
                    placeholder="Describe the property features, amenities, etc.">{{ old('description') }}</textarea>
            </div>

            <div
                style="background: #fafafa; padding: 25px; border-radius: 15px; margin-bottom: 25px; border: 1px dashed #ddd;">
                <h4 style="margin: 0 0 20px 0; display: flex; align-items: center; gap: 8px; color: var(--primary);">
                    <i data-lucide="info" style="width: 18px;"></i> Quick Unit Details
                </h4>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Rent Amount
                            (₹)</label>
                        <input type="number" name="rent_amount" class="admin-input" placeholder="e.g. 25000"
                            value="{{ old('rent_amount') }}">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Area
                            (Sqft)</label>
                        <input type="number" name="sqft" class="admin-input" placeholder="e.g. 1200"
                            value="{{ old('sqft') }}">
                    </div>
                    <div>
                        <label
                            style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Bedrooms</label>
                        <input type="number" name="bedrooms" class="admin-input" placeholder="2"
                            value="{{ old('bedrooms') }}">
                    </div>
                    <div>
                        <label
                            style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Bathrooms</label>
                        <input type="number" name="bathrooms" class="admin-input" placeholder="2"
                            value="{{ old('bathrooms') }}">
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Upload Image</label>
                    <input type="file" name="image" class="admin-input" style="padding: 10px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">OR Image URL</label>
                    <input type="text" name="image_url" class="admin-input" placeholder="https://unsplash.com/..."
                        value="{{ old('image_url') }}">
                </div>
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 30px; display: flex; gap: 20px;">
                <button type="submit" class="btn btn-primary">Create Property</button>
                <a href="{{ route('admin.properties.index') }}" class="btn"
                    style="background: #f0f0f0; color: #333;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
