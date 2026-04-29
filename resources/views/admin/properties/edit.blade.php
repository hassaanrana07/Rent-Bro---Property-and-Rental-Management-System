@extends('layouts.admin')

@section('title', 'Edit Property')
@section('header', 'Modify Property: ' . $property->name)

@section('content')
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Edit Form -->
        <div class="admin-card">
            <div style="padding: 24px; border-bottom: 1px solid var(--border);">
                <h3 style="margin: 0;">Property Details</h3>
            </div>
            <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data"
                style="padding: 24px;">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Property Name</label>
                        <input type="text" name="name" value="{{ $property->name }}" required class="admin-input">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Assign Manager</label>
                        <select name="manager_id" required class="admin-input">
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ $property->manager_id == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Address</label>
                    <input type="text" name="address" value="{{ $property->address }}" required class="admin-input">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">City</label>
                        <input type="text" name="city" value="{{ $property->city }}" required class="admin-input">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">State</label>
                        <input type="text" name="state" value="{{ $property->state }}" required class="admin-input">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">ZIP</label>
                        <input type="text" name="zip" value="{{ $property->zip }}" required class="admin-input">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Description</label>
                    <textarea name="description" rows="5" class="admin-input">{{ $property->description }}</textarea>
                </div>

                @php $mainUnit = $property->units->where('unit_number', 'Main')->first(); @endphp
                <div
                    style="background: #fafafa; padding: 25px; border-radius: 15px; margin-bottom: 25px; border: 1px dashed #ddd;">
                    <h4 style="margin: 0 0 20px 0; display: flex; align-items: center; gap: 8px; color: var(--primary);">
                        <i data-lucide="info" style="width: 18px;"></i> Quick Unit Details
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Rent
                                Amount (₹)</label>
                            <input type="number" name="rent_amount" class="admin-input" placeholder="e.g. 25000"
                                value="{{ $mainUnit->rent_amount ?? '' }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Area
                                (Sqft)</label>
                            <input type="number" name="sqft" class="admin-input" placeholder="e.g. 1200"
                                value="{{ $mainUnit->sqft ?? '' }}">
                        </div>
                        <div>
                            <label
                                style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Bedrooms</label>
                            <input type="number" name="bedrooms" class="admin-input" placeholder="2"
                                value="{{ $mainUnit->bedrooms ?? '' }}">
                        </div>
                        <div>
                            <label
                                style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Bathrooms</label>
                            <input type="number" name="bathrooms" class="admin-input" placeholder="2"
                                value="{{ $mainUnit->bathrooms ?? '' }}">
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Current Image</label>
                    @if($property->image)
                        <img src="{{ $property->image }}"
                            style="width: 150px; height: 100px; border-radius: 10px; object-fit: cover; border: 1px solid #ddd; margin-bottom: 10px;">
                    @else
                        <p style="color: #888; font-size: 14px;">No image set</p>
                    @endif
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Upload New Image</label>
                        <input type="file" name="image" class="admin-input" style="padding: 10px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">OR Image URL</label>
                        <input type="text" name="image_url"
                            value="{{ filter_var($property->image, FILTER_VALIDATE_URL) ? $property->image : '' }}"
                            class="admin-input">
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 30px; display: flex; gap: 20px;">
                    <button type="submit" class="btn btn-primary">Update Property</button>
                    <a href="{{ route('admin.properties.index') }}" class="btn"
                        style="background: #f0f0f0; color: #333;">Cancel</a>
                </div>
            </form>
        </div>

        <!-- Units Management Side Pane -->
        <div class="admin-card">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Associated Units</h3>
                <span class="badge badge-success">{{ $property->units->count() }}</span>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 20px;">
                    @foreach($property->units as $unit)
                        <div
                            style="padding: 15px; background: #f8f9fa; border-radius: 12px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 700;">Unit {{ $unit->unit_number }}</div>
                                <div style="font-size: 12px; color: var(--gray);">{{ $unit->type }} |
                                    ${{ number_format($unit->rent_amount) }}</div>
                            </div>
                            <span class="badge badge-{{ $unit->status == 'available' ? 'success' : 'danger' }}"
                                style="font-size: 10px;">{{ $unit->status }}</span>
                        </div>
                    @endforeach
                </div>
                <a href="#" class="btn btn-primary" style="width: 100%; font-size: 14px;">
                    <i data-lucide="plus-circle" style="width: 16px;"></i> Manage Units
                </a>
            </div>
        </div>
    </div>
@endsection
