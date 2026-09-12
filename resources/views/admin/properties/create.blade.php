@extends('layouts.admin')

@section('title', 'Add Property')
@section('header', 'Register New Real Estate Property')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.properties.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Properties</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 1050px; margin: 0 auto;">
        <div style="padding: 24px 32px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0; font-size: 19px; font-weight: 700; color: var(--text-primary);">Property Specification &amp; Asset Entry</h3>
                <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">Standardized Pakistani real estate inventory onboarding</p>
            </div>
            <span class="badge" style="background: rgba(244,196,48,0.12); color: var(--primary); border: 1px solid rgba(244,196,48,0.3); font-weight: 600; padding: 6px 14px; font-size: 12px;">
                PLMS / RentBro Enterprise
            </span>
        </div>

        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" style="padding: 32px;" id="propertyForm">
            @csrf

            <!-- 1. Basic Information -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">1</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Basic Information</h4>
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1.2fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Property / Estate Name *</label>
                        <input type="text" name="name" required class="admin-input" placeholder="e.g. Royal Palm Luxury Residence" value="{{ old('name') }}">
                    </div>
                    <div>
                        <label class="form-label">Assigned Property Manager *</label>
                        <select name="manager_id" required class="admin-input">
                            <option value="">Select Manager</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}" {{ old('manager_id') == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ $m->role->name ?? 'Staff' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Listing Status *</label>
                        <select name="status" required class="admin-input">
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="for_rent" {{ old('status') == 'for_rent' ? 'selected' : '' }}>For Rent</option>
                            <option value="for_sale" {{ old('status') == 'for_sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="leased" {{ old('status') == 'leased' ? 'selected' : '' }}>Rented / Leased</option>
                            <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                            <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Occupied</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 2. Property Classification (Dynamic Category Selection) -->
            <div style="margin-bottom: 32px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 16px; padding: 22px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">2</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Classification</h4>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 24px;">
                    <div>
                        <label class="form-label">Primary Classification *</label>
                        <div style="display: flex; gap: 12px;">
                            <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px; border-radius: 10px; border: 1px solid var(--border); cursor: pointer; background: rgba(255,255,255,0.03); transition: all 0.2s ease;" id="labelResidential">
                                <input type="radio" name="property_type" value="Residential" {{ old('property_type', 'Residential') === 'Residential' ? 'checked' : '' }} onchange="updateClassification(this.value)" style="accent-color: var(--primary);">
                                <span style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Residential</span>
                            </label>
                            <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px; border-radius: 10px; border: 1px solid var(--border); cursor: pointer; background: rgba(255,255,255,0.03); transition: all 0.2s ease;" id="labelCommercial">
                                <input type="radio" name="property_type" value="Commercial" {{ old('property_type') === 'Commercial' ? 'checked' : '' }} onchange="updateClassification(this.value)" style="accent-color: var(--primary);">
                                <span style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Commercial</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Property Category / Sub-type *</label>
                        <select name="category" id="categorySelect" required class="admin-input">
                            <!-- Populated dynamically via JS -->
                        </select>
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px; display: block;">Specific category tailored to chosen classification</span>
                    </div>
                </div>
            </div>

            <!-- 3. Transaction Type -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">3</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Transaction Type</h4>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Transaction Objective *</label>
                        <select name="type" id="transactionTypeSelect" required class="admin-input" onchange="updateTransactionType(this.value)">
                            <option value="Rent" {{ old('type') == 'Rent' ? 'selected' : '' }}>For Rent</option>
                            <option value="Buy" {{ old('type') == 'Buy' ? 'selected' : '' }}>For Sale</option>
                            <option value="Lease" {{ old('type') == 'Lease' ? 'selected' : '' }}>Commercial Lease</option>
                        </select>
                    </div>
                    <div style="display: flex; align-items: center; padding-top: 24px; font-size: 13px; color: var(--text-muted);">
                        <i data-lucide="info" style="width: 16px; height: 16px; color: var(--primary); margin-right: 8px; flex-shrink: 0;"></i>
                        <span>Selecting For Rent or For Sale automatically emphasizes the appropriate valuation parameters.</span>
                    </div>
                </div>
            </div>

            <!-- 4. Location (Pakistani Administrative Hierarchy) -->
            <div style="margin-bottom: 32px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 16px; padding: 22px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">4</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Location (Pakistan)</h4>
                </div>

                <div style="display: grid; grid-template-columns: 1.2fr 1.2fr 1fr; gap: 20px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Province / Administrative Region *</label>
                        <select name="state" id="provinceSelect" required class="admin-input" onchange="updateCities(this.value)">
                            <option value="">Select Province / Region</option>
                            <option value="Punjab" {{ old('state', 'Punjab') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                            <option value="Sindh" {{ old('state') == 'Sindh' ? 'selected' : '' }}>Sindh</option>
                            <option value="Khyber Pakhtunkhwa (KP)" {{ old('state') == 'Khyber Pakhtunkhwa (KP)' ? 'selected' : '' }}>Khyber Pakhtunkhwa (KP)</option>
                            <option value="Balochistan" {{ old('state') == 'Balochistan' ? 'selected' : '' }}>Balochistan</option>
                            <option value="Islamabad Capital Territory" {{ old('state') == 'Islamabad Capital Territory' ? 'selected' : '' }}>Islamabad Capital Territory</option>
                            <option value="Azad Jammu & Kashmir (AJK)" {{ old('state') == 'Azad Jammu & Kashmir (AJK)' ? 'selected' : '' }}>Azad Jammu &amp; Kashmir (AJK)</option>
                            <option value="Gilgit-Baltistan" {{ old('state') == 'Gilgit-Baltistan' ? 'selected' : '' }}>Gilgit-Baltistan</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">City * (Dependent on Province)</label>
                        <select name="city" id="citySelect" required class="admin-input">
                            <option value="">Select City</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Postal / ZIP Code</label>
                        <input type="text" name="zip" class="admin-input" placeholder="e.g. 54000" value="{{ old('zip', '54000') }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Locality / Sector</label>
                        <input type="text" name="locality" class="admin-input" placeholder="e.g. DHA Phase 6, Sector F-7, Clifton Block 2" value="{{ old('locality') }}">
                    </div>
                    <div>
                        <label class="form-label">Nearby Landmark</label>
                        <input type="text" name="landmark" class="admin-input" placeholder="e.g. Near Packages Mall, Centaurus Mall" value="{{ old('landmark') }}">
                    </div>
                </div>

                <div>
                    <label class="form-label">Full Street Address *</label>
                    <input type="text" name="address" required class="admin-input" placeholder="e.g. Plot 42-B, Main Boulevard, Sector Commercial" value="{{ old('address') }}">
                </div>
            </div>

            <!-- 5. Property Specifications & Marla Sizing -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">5</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Area &amp; Specifications</h4>
                </div>

                <!-- Area in Marla + Live calculation (1 Marla = 100 sq ft) -->
                <div style="display: grid; grid-template-columns: 1.5fr 1fr 2fr; gap: 20px; align-items: end; margin-bottom: 22px; background: rgba(244,196,48,0.04); border: 1px solid rgba(244,196,48,0.2); border-radius: 12px; padding: 18px;">
                    <div>
                        <label class="form-label" style="color: var(--primary); font-weight: 700;">Area in Marla *</label>
                        <input type="number" step="0.1" min="0.1" name="area" id="areaMarlaInput" required class="admin-input" placeholder="e.g. 10" value="{{ old('area', 10) }}" oninput="calculateSqFt(this.value)">
                        <input type="hidden" name="area_unit" value="Marla">
                    </div>
                    <div>
                        <label class="form-label">Primary Unit</label>
                        <input type="text" readonly class="admin-input" value="Marla" style="background: rgba(255,255,255,0.06); cursor: not-allowed;">
                    </div>
                    <div>
                        <span style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); display: block; margin-bottom: 4px;">Square Foot Equivalent (1 Marla = 100 sq ft)</span>
                        <div id="sqftDisplay" style="font-size: 18px; font-weight: 800; color: var(--text-primary); font-family: monospace;">
                            1,000 sq ft
                        </div>
                    </div>
                </div>

                <!-- Numeric Steppers / Spec Counters -->
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 22px;">
                    <div id="specBedrooms">
                        <label class="form-label">Bedrooms</label>
                        <input type="number" min="0" name="bedrooms" class="admin-input" placeholder="e.g. 4" value="{{ old('bedrooms', 4) }}">
                    </div>
                    <div>
                        <label class="form-label">Washrooms / Baths</label>
                        <input type="number" min="0" name="bathrooms" class="admin-input" placeholder="e.g. 4" value="{{ old('bathrooms', 4) }}">
                    </div>
                    <div id="specKitchens">
                        <label class="form-label">Kitchens</label>
                        <input type="number" min="0" name="kitchens" class="admin-input" placeholder="e.g. 2" value="{{ old('kitchens', 2) }}">
                    </div>
                    <div>
                        <label class="form-label">Storeys / Floors</label>
                        <input type="number" min="1" name="floors" class="admin-input" placeholder="e.g. 2" value="{{ old('floors', 2) }}">
                    </div>
                </div>

                <!-- Facilities & Layout Checkboxes -->
                <div id="facilitiesContainer">
                    <label class="form-label" style="margin-bottom: 10px;">Facilities &amp; Architectural Features</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; background: rgba(255,255,255,0.02); padding: 18px; border-radius: 12px; border: 1px solid var(--border);">
                        <label id="featDrawingRoom" style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="drawing_room" value="1" {{ old('drawing_room', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Drawing Room</span>
                        </label>
                        <label id="featDiningRoom" style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="dining_room" value="1" {{ old('dining_room', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Dining Room</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="garage" value="1" {{ old('garage', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Garage / Car Porch</span>
                        </label>
                        <label id="featLawn" style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="lawn" value="1" {{ old('lawn', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Lawn / Garden</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="balcony" value="1" {{ old('balcony', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Balcony / Terrace</span>
                        </label>
                        <label id="featServantQuarter" style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; color: var(--text-primary);">
                            <input type="checkbox" name="servant_quarter" value="1" {{ old('servant_quarter', 1) ? 'checked' : '' }} style="accent-color: var(--primary); width: 17px; height: 17px;">
                            <span>Servant Quarter</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- 6. Valuation -->
            <div style="margin-bottom: 32px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 16px; padding: 22px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">6</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Valuation (PKR)</h4>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div id="salePriceContainer">
                        <label class="form-label" style="font-weight: 700;">Acquisition / Sale Price (PKR)</label>
                        <input type="number" min="0" name="price" class="admin-input" placeholder="e.g. 75000000" value="{{ old('price') }}">
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">Primary for For Sale properties</span>
                    </div>

                    <div id="rentPriceContainer">
                        <label class="form-label" style="font-weight: 700;">Rental Rate (PKR / Month)</label>
                        <input type="number" min="0" name="rent_price" class="admin-input" placeholder="e.g. 350000" value="{{ old('rent_price') }}">
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">Primary for For Rent / Lease tenancies</span>
                    </div>
                </div>
            </div>

            <!-- 7. Media & Gallery Management -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">7</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Media &amp; Property Gallery</h4>
                </div>

                <!-- Primary Image -->
                <div style="background: rgba(244,196,48,0.03); border: 1px solid rgba(244,196,48,0.2); border-radius: 14px; padding: 20px; margin-bottom: 22px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <span class="badge" style="background: var(--primary); color: #000; font-weight: 700; font-size: 11px;">PRIMARY IMAGE</span>
                        <span style="font-size: 13px; color: var(--text-muted);">Used for catalog thumbnail, featured cards &amp; hero view</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label class="form-label">Upload Primary File</label>
                            <input type="file" name="image" class="admin-input" accept="image/*" style="padding: 10px;">
                        </div>
                        <div>
                            <label class="form-label">OR Primary Image Web URL</label>
                            <input type="url" name="image_url" class="admin-input" placeholder="https://images.unsplash.com/..." value="{{ old('image_url') }}">
                        </div>
                    </div>
                </div>

                <!-- Additional Gallery (5-10 images) -->
                <div style="background: rgba(255,255,255,0.02); border: 1px dashed var(--border); border-radius: 14px; padding: 22px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <div>
                            <div style="font-weight: 700; font-size: 14px; color: var(--text-primary);">Additional Gallery Images</div>
                            <span style="font-size: 12px; color: var(--text-muted);">Support 5–10 photos showcasing interior, exterior &amp; amenities</span>
                        </div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label class="form-label">Upload Multiple Gallery Files</label>
                        <input type="file" name="gallery_files[]" multiple class="admin-input" accept="image/*" style="padding: 10px;">
                        <span style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px; display: block;">Select multiple high-resolution photos (Hold Ctrl/Cmd to select 5–10 files)</span>
                    </div>

                    <div>
                        <label class="form-label">Add Gallery Image URLs</label>
                        <div id="galleryUrlContainer" style="display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; gap: 10px;">
                                <input type="url" name="gallery_urls[]" class="admin-input" placeholder="https://images.unsplash.com/photo-...">
                                <button type="button" class="btn-action" onclick="addGalleryUrlRow()" title="Add another URL row">
                                    <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 8. Description -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">8</div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Property Description</h4>
                </div>

                <textarea name="description" rows="5" class="admin-input" placeholder="Provide comprehensive description of the architectural features, interior fittings, security covenants, proximity to arterial roads, and occupancy guidelines...">{{ old('description') }}</textarea>
            </div>

            <!-- Supporting Document Upload (PDF Only - Optional) -->
            <div style="margin-bottom: 32px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 12px; padding: 22px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
                            <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                        </div>
                        <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; text-transform: uppercase; letter-spacing: 0.06em;">Supporting Document (Optional)</h4>
                    </div>
                    <span class="badge badge-info" style="font-size: 11px;">PDF Format Only &bull; Max 10MB</span>
                </div>
                <p style="font-size: 12.5px; color: var(--text-muted); margin: 0 0 14px 0;">Attach an official title deed, registry papers, floor plan, or architectural blueprint in PDF format.</p>
                <input type="file" name="document" accept="application/pdf" class="admin-input" style="padding: 10px;">
            </div>

            <!-- 9. Save / Publish controls -->
            <div style="border-top: 1px solid var(--border); padding-top: 24px; display: flex; gap: 16px; justify-content: flex-end;">
                <a href="{{ route('admin.properties.index') }}" class="btn" style="background: rgba(255,255,255,0.06); color: var(--text-primary); border: 1px solid var(--border); padding: 12px 24px; text-decoration: none; border-radius: 10px; font-weight: 600;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 15px; font-weight: 700;">
                    Save &amp; Publish Estate
                </button>
            </div>
        </form>
    </div>

    <script>
        // Structured Pakistani Administrative Hierarchy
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

        // Category options based on Classification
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
                catSelect.appendChild(opt);
            });

            // Conditional residential fields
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

            // Active visual styles on radio wrappers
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

        // Real-time Marla to Sq Ft calculation (1 Marla = 100 sq ft)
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

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            const initialProvince = document.getElementById('provinceSelect').value || 'Punjab';
            const initialCity = "{{ old('city', 'Lahore') }}";
            updateCities(initialProvince, initialCity);

            const initialType = document.querySelector('input[name="property_type"]:checked')?.value || 'Residential';
            updateClassification(initialType);

            const initialTx = document.getElementById('transactionTypeSelect').value || 'Rent';
            updateTransactionType(initialTx);

            const initialMarla = document.getElementById('areaMarlaInput').value || 10;
            calculateSqFt(initialMarla);
        });
    </script>
@endsection
