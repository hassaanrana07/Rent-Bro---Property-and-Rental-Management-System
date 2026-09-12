@extends('layouts.admin')

@section('title', 'Edit Property')
@section('header', 'Modify Property: ' . $property->name)

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.properties.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Properties</span>
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
        <!-- Edit Form -->
        <div class="admin-card">
            <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Update Estate Details</h3>
                    <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">Standardized Pakistani real estate asset management</p>
                </div>
                <span class="badge" style="background: rgba(244,196,48,0.12); color: var(--primary); border: 1px solid rgba(244,196,48,0.3); font-weight: 600; padding: 5px 12px; font-size: 12px;">
                    ID #{{ $property->id }}
                </span>
            </div>

            <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" style="padding: 30px;" id="propertyEditForm">
                @csrf
                @method('PUT')

                <!-- 1. Basic Information -->
                <div style="margin-bottom: 28px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">1</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Basic Information</h4>
                    </div>

                    <div style="display: grid; grid-template-columns: 2fr 1.2fr 1fr; gap: 18px;">
                        <div>
                            <label class="form-label">Property Name *</label>
                            <input type="text" name="name" value="{{ old('name', $property->name) }}" required class="admin-input">
                        </div>
                        <div>
                            <label class="form-label">Assigned Manager *</label>
                            <select name="manager_id" required class="admin-input">
                                @foreach($managers as $m)
                                    <option value="{{ $m->id }}" {{ old('manager_id', $property->manager_id) == $m->id ? 'selected' : '' }}>
                                        {{ $m->name }} ({{ $m->role->name ?? 'Staff' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status *</label>
                            <select name="status" required class="admin-input">
                                <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="for_rent" {{ old('status', $property->status) == 'for_rent' ? 'selected' : '' }}>For Rent</option>
                                <option value="for_sale" {{ old('status', $property->status) == 'for_sale' ? 'selected' : '' }}>For Sale</option>
                                <option value="leased" {{ old('status', $property->status) == 'leased' ? 'selected' : '' }}>Rented / Leased</option>
                                <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                                <option value="occupied" {{ old('status', $property->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 2. Property Classification -->
                <div style="margin-bottom: 28px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 14px; padding: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">2</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Classification</h4>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 20px;">
                        <div>
                            <label class="form-label">Primary Classification *</label>
                            <div style="display: flex; gap: 10px;">
                                <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; border-radius: 10px; border: 1px solid var(--border); cursor: pointer; background: rgba(255,255,255,0.03);" id="labelResidential">
                                    <input type="radio" name="property_type" value="Residential" {{ old('property_type', $property->property_type) === 'Residential' ? 'checked' : '' }} onchange="updateClassification(this.value)" style="accent-color: var(--primary);">
                                    <span style="font-size: 13.5px; font-weight: 600; color: var(--text-primary);">Residential</span>
                                </label>
                                <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; border-radius: 10px; border: 1px solid var(--border); cursor: pointer; background: rgba(255,255,255,0.03);" id="labelCommercial">
                                    <input type="radio" name="property_type" value="Commercial" {{ old('property_type', $property->property_type) === 'Commercial' ? 'checked' : '' }} onchange="updateClassification(this.value)" style="accent-color: var(--primary);">
                                    <span style="font-size: 13.5px; font-weight: 600; color: var(--text-primary);">Commercial</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="form-label">Category / Sub-type *</label>
                            <select name="category" id="categorySelect" required class="admin-input">
                                <!-- Populated dynamically -->
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 3. Transaction Type -->
                <div style="margin-bottom: 28px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">3</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Transaction Type</h4>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                        <div>
                            <label class="form-label">Transaction Objective *</label>
                            <select name="type" id="transactionTypeSelect" required class="admin-input" onchange="updateTransactionType(this.value)">
                                <option value="Rent" {{ old('type', $property->type) == 'Rent' ? 'selected' : '' }}>For Rent</option>
                                <option value="Buy" {{ old('type', $property->type) == 'Buy' || old('type', $property->type) == 'Sale' ? 'selected' : '' }}>For Sale</option>
                                <option value="Lease" {{ old('type', $property->type) == 'Lease' ? 'selected' : '' }}>Commercial Lease</option>
                            </select>
                        </div>
                        <div style="display: flex; align-items: center; padding-top: 24px; font-size: 13px; color: var(--text-muted);">
                            <i data-lucide="info" style="width: 16px; height: 16px; color: var(--primary); margin-right: 8px; flex-shrink: 0;"></i>
                            <span>Financial values are configured under Section 6.</span>
                        </div>
                    </div>
                </div>

                <!-- 4. Location (Pakistani Administrative Hierarchy) -->
                <div style="margin-bottom: 28px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 14px; padding: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">4</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Location (Pakistan)</h4>
                    </div>

                    <div style="display: grid; grid-template-columns: 1.2fr 1.2fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Province / Region *</label>
                            <select name="state" id="provinceSelect" required class="admin-input" onchange="updateCities(this.value)">
                                <option value="">Select Province / Region</option>
                                <option value="Punjab" {{ old('state', $property->state) == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Sindh" {{ old('state', $property->state) == 'Sindh' ? 'selected' : '' }}>Sindh</option>
                                <option value="Khyber Pakhtunkhwa (KP)" {{ old('state', $property->state) == 'Khyber Pakhtunkhwa (KP)' ? 'selected' : '' }}>Khyber Pakhtunkhwa (KP)</option>
                                <option value="Balochistan" {{ old('state', $property->state) == 'Balochistan' ? 'selected' : '' }}>Balochistan</option>
                                <option value="Islamabad Capital Territory" {{ old('state', $property->state) == 'Islamabad Capital Territory' ? 'selected' : '' }}>Islamabad Capital Territory</option>
                                <option value="Azad Jammu & Kashmir (AJK)" {{ old('state', $property->state) == 'Azad Jammu & Kashmir (AJK)' ? 'selected' : '' }}>Azad Jammu &amp; Kashmir (AJK)</option>
                                <option value="Gilgit-Baltistan" {{ old('state', $property->state) == 'Gilgit-Baltistan' ? 'selected' : '' }}>Gilgit-Baltistan</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">City * (Dependent)</label>
                            <select name="city" id="citySelect" required class="admin-input">
                                <option value="">Select City</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Postal / ZIP Code</label>
                            <input type="text" name="zip" value="{{ old('zip', $property->zip) }}" class="admin-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Locality / Sector</label>
                            <input type="text" name="locality" value="{{ old('locality', $property->locality) }}" class="admin-input">
                        </div>
                        <div>
                            <label class="form-label">Nearby Landmark</label>
                            <input type="text" name="landmark" value="{{ old('landmark', $property->landmark) }}" class="admin-input">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Full Street Address *</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" required class="admin-input">
                    </div>
                </div>

                <!-- 5. Area & Specifications -->
                <div style="margin-bottom: 28px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">5</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Area &amp; Specifications</h4>
                    </div>

                    <!-- Marla input & live calculation -->
                    <div style="display: grid; grid-template-columns: 1.5fr 1fr 2fr; gap: 18px; align-items: end; margin-bottom: 20px; background: rgba(244,196,48,0.04); border: 1px solid rgba(244,196,48,0.2); border-radius: 12px; padding: 16px;">
                        <div>
                            <label class="form-label" style="color: var(--primary); font-weight: 700;">Area in Marla *</label>
                            <input type="number" step="0.1" min="0.1" name="area" id="areaMarlaInput" required class="admin-input" value="{{ old('area', $property->area ?: 10) }}" oninput="calculateSqFt(this.value)">
                            <input type="hidden" name="area_unit" value="Marla">
                        </div>
                        <div>
                            <label class="form-label">Unit</label>
                            <input type="text" readonly class="admin-input" value="Marla" style="background: rgba(255,255,255,0.06); cursor: not-allowed;">
                        </div>
                        <div>
                            <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); display: block; margin-bottom: 4px;">Square Foot Equivalent (1 Marla = 100 sq ft)</span>
                            <div id="sqftDisplay" style="font-size: 17px; font-weight: 800; color: var(--text-primary); font-family: monospace;">
                                {{ number_format(($property->area ?: 10) * 100) }} sq ft
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px;">
                        <div id="specBedrooms">
                            <label class="form-label">Bedrooms</label>
                            <input type="number" min="0" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" class="admin-input">
                        </div>
                        <div>
                            <label class="form-label">Baths</label>
                            <input type="number" min="0" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" class="admin-input">
                        </div>
                        <div id="specKitchens">
                            <label class="form-label">Kitchens</label>
                            <input type="number" min="0" name="kitchens" value="{{ old('kitchens', $property->kitchens ?: 1) }}" class="admin-input">
                        </div>
                        <div>
                            <label class="form-label">Floors</label>
                            <input type="number" min="1" name="floors" value="{{ old('floors', $property->floors ?: 2) }}" class="admin-input">
                        </div>
                    </div>

                    <!-- Facilities Checkboxes -->
                    <label class="form-label" style="margin-bottom: 10px;">Layout Features &amp; Amenities</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; background: rgba(255,255,255,0.02); padding: 16px; border-radius: 12px; border: 1px solid var(--border);">
                        <label id="featDrawingRoom" style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="drawing_room" value="1" {{ old('drawing_room', $property->drawing_room) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Drawing Room</span>
                        </label>
                        <label id="featDiningRoom" style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="dining_room" value="1" {{ old('dining_room', $property->dining_room) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Dining Room</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="garage" value="1" {{ old('garage', $property->garage) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Garage / Porch</span>
                        </label>
                        <label id="featLawn" style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="lawn" value="1" {{ old('lawn', $property->lawn) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Lawn / Garden</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="balcony" value="1" {{ old('balcony', $property->balcony) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Balcony</span>
                        </label>
                        <label id="featServantQuarter" style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px;">
                            <input type="checkbox" name="servant_quarter" value="1" {{ old('servant_quarter', $property->servant_quarter) ? 'checked' : '' }} style="accent-color: var(--primary);">
                            <span>Servant Quarter</span>
                        </label>
                    </div>
                </div>

                <!-- 6. Valuation -->
                <div style="margin-bottom: 28px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 14px; padding: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">6</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Valuation (PKR)</h4>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div id="salePriceContainer">
                            <label class="form-label" style="font-weight: 700;">Sale Price (PKR)</label>
                            <input type="number" min="0" name="price" class="admin-input" placeholder="e.g. 85000000" value="{{ old('price', $property->price) }}">
                        </div>
                        <div id="rentPriceContainer">
                            <label class="form-label" style="font-weight: 700;">Rent Rate (PKR / Month)</label>
                            <input type="number" min="0" name="rent_price" class="admin-input" placeholder="e.g. 350000" value="{{ old('rent_price', $property->rent_price) }}">
                        </div>
                    </div>
                </div>

                <!-- 7. Media & Gallery Uploads -->
                <div style="margin-bottom: 28px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">7</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Media &amp; Property Gallery</h4>
                    </div>

                    <div style="background: rgba(244,196,48,0.03); border: 1px solid rgba(244,196,48,0.2); border-radius: 12px; padding: 18px; margin-bottom: 18px;">
                        <span class="badge" style="background: var(--primary); color: #000; font-weight: 700; font-size: 11px; margin-bottom: 10px; display: inline-block;">PRIMARY HERO IMAGE</span>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <input type="file" name="image" class="admin-input" accept="image/*" style="padding: 10px;">
                            <input type="url" name="image_url" class="admin-input" placeholder="Or new primary image URL..." value="{{ filter_var($property->image, FILTER_VALIDATE_URL) ? $property->image : '' }}">
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.02); border: 1px dashed var(--border); border-radius: 12px; padding: 18px;">
                        <label class="form-label">Add More Gallery Images (Upload Files or URLs)</label>
                        <input type="file" name="gallery_files[]" multiple class="admin-input" accept="image/*" style="padding: 10px; margin-bottom: 12px;">
                        
                        <div id="galleryUrlContainer" style="display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; gap: 10px;">
                                <input type="url" name="gallery_urls[]" class="admin-input" placeholder="Add additional image URL...">
                                <button type="button" class="btn-action" onclick="addGalleryUrlRow()" title="Add another URL row">
                                    <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 8. Description -->
                <div style="margin-bottom: 28px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">8</div>
                        <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Description</h4>
                    </div>

                    <textarea name="description" rows="5" class="admin-input">{{ old('description', $property->description) }}</textarea>
                </div>

                <!-- Supporting Document Upload (PDF Only - Optional) -->
                <div style="margin-bottom: 28px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 12px; padding: 20px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 26px; height: 26px; border-radius: 7px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px;">
                                <i data-lucide="file-text" style="width: 14px; height: 14px;"></i>
                            </div>
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Supporting Document (Optional)</h4>
                        </div>
                        <span class="badge badge-info" style="font-size: 11px;">PDF Format Only &bull; Max 10MB</span>
                    </div>

                    @if($property->document)
                        <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.25); border-radius: 8px; padding: 10px 14px; margin-bottom: 12px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i data-lucide="check-circle" style="width: 16px; height: 16px; color: #22c55e;"></i>
                                <span style="font-size: 13px; font-weight: 600; color: var(--text-primary);">
                                    {{ $property->document->filename }} ({{ $property->document->formatted_size }})
                                </span>
                            </div>
                            <a href="{{ route('admin.documents.download', $property->document->id) }}" class="btn btn-primary" style="padding: 4px 10px; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none;">
                                <i data-lucide="download" style="width: 13px; height: 13px;"></i>
                                <span>Download PDF</span>
                            </a>
                        </div>
                    @endif

                    <p style="font-size: 12px; color: var(--text-muted); margin: 0 0 10px 0;">Upload or replace the supporting document (title deed, blueprints, NOC):</p>
                    <input type="file" name="document" accept="application/pdf" class="admin-input" style="padding: 10px;">
                </div>

                <!-- 9. Save / Publish controls -->
                <div style="border-top: 1px solid var(--border); padding-top: 20px; display: flex; gap: 14px; justify-content: flex-end;">
                    <a href="{{ route('admin.properties.index') }}" class="btn" style="background: rgba(255,255,255,0.06); color: var(--text-primary); border: 1px solid var(--border); padding: 12px 24px; text-decoration: none; border-radius: 10px; font-weight: 600;">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 15px; font-weight: 700;">
                        Save Estate Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Preview Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Primary Image Preview -->
            <div class="admin-card" style="padding: 20px;">
                <div style="font-weight: 700; font-size: 14px; margin-bottom: 12px; color: var(--text-primary);">Current Hero Image</div>
                <div style="border-radius: 12px; overflow: hidden; height: 180px; background: #000;">
                    <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>

            <!-- Gallery Images Preview -->
            @if(!empty($property->gallery_images) && is_array($property->gallery_images))
                <div class="admin-card" style="padding: 20px;">
                    <div style="font-weight: 700; font-size: 14px; margin-bottom: 12px; color: var(--text-primary);">Gallery Photos ({{ count($property->gallery_images) }})</div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        @foreach($property->gallery_images as $gImg)
                            <div style="height: 80px; border-radius: 8px; overflow: hidden; background: #111;">
                                <img src="{{ $gImg }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quick Info Card -->
            <div class="admin-card" style="padding: 20px;">
                <div style="font-weight: 700; font-size: 14px; margin-bottom: 10px; color: var(--text-primary);">Asset Metrics</div>
                <div style="font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                    <div><strong>Valuation:</strong> <span style="color: var(--primary);">{{ $property->formatted_price }}</span></div>
                    <div><strong>Area:</strong> {{ $property->formatted_area }}</div>
                    <div><strong>Location:</strong> {{ $property->city }}, {{ $property->state }}</div>
                    <div><strong>Manager:</strong> {{ $property->manager->name ?? 'Unassigned' }}</div>
                    <div style="margin-top: 10px;">
                        <a href="{{ route('properties.show', $property->id) }}" target="_blank" style="color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                            <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                            <span>View Public Page</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const PAKISTAN_PROVINCES_CITIES = {
            "Punjab": [
                "Lahore", "Rawalpindi", "Faisalabad", "Multan", "Gujranwala", 
                "Sialkot", "Bahawalpur", "Sargodha", "Sheikhupura", "Gujarat", 
                "Jhelum", "Sahiwal", "Rahim Yar Khan", "Kasur", "Dera Ghazi Khan"
            ],
            "Sindh": [
                "Karachi", "Hyderabad", "Sukkur", "Larkana", "Nawabshah", 
                "Mirpur Khas", "Thatta", "Badin", "Jacobabad", "Shikarpur"
            ],
            "Khyber Pakhtunkhwa (KP)": [
                "Peshawar", "Abbottabad", "Mardan", "Swat", "Kohat", 
                "Dera Ismail Khan", "Haripur", "Mansehra", "Nowshera", "Bannu"
            ],
            "Balochistan": [
                "Quetta", "Gwadar", "Turbat", "Khuzdar", "Sibi", 
                "Hub", "Chaman", "Zhob", "Loralai"
            ],
            "Islamabad Capital Territory": [
                "Islamabad"
            ],
            "Azad Jammu & Kashmir (AJK)": [
                "Muzaffarabad", "Mirpur", "Rawalakot", "Kotli", "Bhimber", "Bagh"
            ],
            "Gilgit-Baltistan": [
                "Gilgit", "Skardu", "Hunza", "Diamer", "Ghizer", "Ghanche"
            ]
        };

        const CATEGORIES_MAP = {
            "Residential": [
                "House", "Modern Apartment", "Flat", "Luxury Villa", 
                "Farm House", "Upper Portion", "Lower Portion", 
                "Residential Plot", "Penthouse", "Other Residential"
            ],
            "Commercial": [
                "Executive Office", "Retail Shop", "Commercial Plaza", 
                "Warehouse", "Factory", "Commercial Building", 
                "Commercial Plot", "Showroom", "Other Commercial"
            ]
        };

        const currentCategory = "{{ old('category', $property->category) }}";

        function updateCities(selectedProvince, preselectedCity = '') {
            const citySelect = document.getElementById('citySelect');
            citySelect.innerHTML = '<option value="">Select City</option>';
            
            if (selectedProvince && PAKISTAN_PROVINCES_CITIES[selectedProvince]) {
                PAKISTAN_PROVINCES_CITIES[selectedProvince].forEach(city => {
                    const opt = document.createElement('option');
                    opt.value = city;
                    opt.textContent = city;
                    if (preselectedCity && preselectedCity.toLowerCase() === city.toLowerCase()) {
                        opt.selected = true;
                    }
                    citySelect.appendChild(opt);
                });
            }
        }

        function updateClassification(type) {
            const catSelect = document.getElementById('categorySelect');
            catSelect.innerHTML = '';
            
            const categories = CATEGORIES_MAP[type] || CATEGORIES_MAP['Residential'];
            categories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat;
                opt.textContent = cat;
                if (currentCategory && (currentCategory.toLowerCase() === cat.toLowerCase() || currentCategory.includes(cat))) {
                    opt.selected = true;
                }
                catSelect.appendChild(opt);
            });

            const isRes = type === 'Residential';
            const specBedrooms = document.getElementById('specBedrooms');
            const specKitchens = document.getElementById('specKitchens');
            const featDrawingRoom = document.getElementById('featDrawingRoom');
            const featDiningRoom = document.getElementById('featDiningRoom');
            const featLawn = document.getElementById('featLawn');
            const featServantQuarter = document.getElementById('featServantQuarter');

            if (specBedrooms) specBedrooms.style.display = isRes ? 'block' : 'none';
            if (specKitchens) specKitchens.style.display = isRes ? 'block' : 'none';
            if (featDrawingRoom) featDrawingRoom.style.display = isRes ? 'flex' : 'none';
            if (featDiningRoom) featDiningRoom.style.display = isRes ? 'flex' : 'none';
            if (featLawn) featLawn.style.display = isRes ? 'flex' : 'none';
            if (featServantQuarter) featServantQuarter.style.display = isRes ? 'flex' : 'none';

            const labelRes = document.getElementById('labelResidential');
            const labelCom = document.getElementById('labelCommercial');
            if (isRes) {
                labelRes.style.borderColor = 'var(--primary)';
                labelRes.style.background = 'rgba(244,196,48,0.08)';
                labelCom.style.borderColor = 'var(--border)';
                labelCom.style.background = 'rgba(255,255,255,0.03)';
            } else {
                labelCom.style.borderColor = 'var(--primary)';
                labelCom.style.background = 'rgba(244,196,48,0.08)';
                labelRes.style.borderColor = 'var(--border)';
                labelRes.style.background = 'rgba(255,255,255,0.03)';
            }
        }

        function updateTransactionType(val) {
            const saleContainer = document.getElementById('salePriceContainer');
            const rentContainer = document.getElementById('rentPriceContainer');
            if (val === 'Buy' || val === 'Sale') {
                if (saleContainer) {
                    saleContainer.style.opacity = '1';
                    saleContainer.querySelector('input').style.borderColor = 'var(--primary)';
                }
                if (rentContainer) {
                    rentContainer.style.opacity = '0.6';
                    rentContainer.querySelector('input').style.borderColor = 'var(--border)';
                }
            } else {
                if (rentContainer) {
                    rentContainer.style.opacity = '1';
                    rentContainer.querySelector('input').style.borderColor = 'var(--primary)';
                }
                if (saleContainer) {
                    saleContainer.style.opacity = '0.6';
                    saleContainer.querySelector('input').style.borderColor = 'var(--border)';
                }
            }
        }

        function calculateSqFt(marla) {
            const display = document.getElementById('sqftDisplay');
            const val = parseFloat(marla);
            if (!isNaN(val) && val > 0) {
                const sqft = Math.round(val * 100);
                display.textContent = sqft.toLocaleString() + ' sq ft';
            } else {
                display.textContent = '0 sq ft';
            }
        }

        function addGalleryUrlRow() {
            const container = document.getElementById('galleryUrlContainer');
            const div = document.createElement('div');
            div.style.cssText = 'display: flex; gap: 10px; animation: fadeIn 0.2s ease;';
            div.innerHTML = `
                <input type="url" name="gallery_urls[]" class="admin-input" placeholder="https://images.unsplash.com/photo-...">
                <button type="button" class="btn-action" onclick="this.parentElement.remove()" style="color: #ef4444; background: rgba(239,68,68,0.1);">
                    <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                </button>
            `;
            container.appendChild(div);
            if (window.lucide) lucide.createIcons();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const initialProvince = "{{ old('state', $property->state) }}" || 'Punjab';
            const initialCity = "{{ old('city', $property->city) }}";
            updateCities(initialProvince, initialCity);

            const initialType = "{{ old('property_type', $property->property_type) }}" || 'Residential';
            updateClassification(initialType);

            const initialTx = "{{ old('type', $property->type) }}" || 'Rent';
            updateTransactionType(initialTx);

            const initialMarla = "{{ old('area', $property->area ?: 10) }}";
            calculateSqFt(initialMarla);
        });
    </script>
@endsection
