@extends('layouts.admin')

@section('title', $property->name . ' — Property Details')
@section('header', 'Property Dossier: ' . $property->name)

@section('content')
    <!-- Top Action Bar with Clear Back Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
        <a href="{{ route('admin.properties.index') }}" class="btn" style="background: var(--card-bg); border: 1.5px solid var(--primary); color: var(--primary); padding: 9px 20px; font-size: 13.5px; font-weight: 700; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: var(--transition);">
            <i data-lucide="arrow-left" style="width: 17px; height: 17px; stroke-width: 2.5;"></i>
            <span>Back to Properties List</span>
        </a>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="{{ route('admin.reports.export-properties', ['ids' => $property->id, 'format' => 'pdf']) }}" target="_blank" class="btn btn-primary" style="padding: 9px 16px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-radius: 10px;">
                <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                <span>Download PDF Report</span>
            </a>
            <a href="{{ route('admin.reports.export-properties', ['ids' => $property->id, 'format' => 'csv']) }}" class="btn" style="background: #FFFBEB; border: 1px solid var(--primary); color: #92400E; padding: 9px 16px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-radius: 10px;">
                <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: var(--primary);"></i>
                <span>Download CSV</span>
            </a>

            <a href="{{ route('properties.show', $property->id) }}" target="_blank" class="btn" style="background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-primary); padding: 9px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-radius: 10px;">
                <i data-lucide="external-link" style="width: 15px; height: 15px; color: var(--primary);"></i>
                <span>Storefront View</span>
            </a>

            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn" style="background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-primary); padding: 9px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-radius: 10px;">
                <i data-lucide="edit-3" style="width: 15px; height: 15px; color: var(--primary);"></i>
                <span>Edit Property</span>
            </a>

            @if(strtolower($property->status) !== 'sold')
                <a href="{{ route('admin.sales.create', ['property_id' => $property->id]) }}" class="btn btn-primary" style="padding: 9px 20px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border-radius: 10px;">
                    <i data-lucide="badge-dollar-sign" style="width: 16px; height: 16px;"></i>
                    <span>Record Sale</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Sold Status Notice (If Sold) -->
    @if(strtolower($property->status) === 'sold')
        <div style="margin-bottom: 20px; padding: 16px 20px; border-radius: 12px; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.3); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #ef4444; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i data-lucide="check-check" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 2px 0; font-size: 14.5px; font-weight: 800; color: #ef4444;">PROPERTY SOLD &amp; TRANSACTED</h4>
                    <div style="font-size: 12px; color: var(--text-muted);">
                        @if($property->latestSale)
                            Sold to <strong>{{ $property->latestSale->buyer_name }}</strong> on {{ \Carbon\Carbon::parse($property->latestSale->sale_date)->format('M d, Y') }} for <strong>PKR {{ number_format($property->latestSale->final_sale_price) }}</strong>.
                        @else
                            Marked as Sold in database.
                        @endif
                    </div>
                </div>
            </div>

            @if($property->latestSale)
                <a href="{{ route('admin.sales.show', $property->latestSale->id) }}" class="btn" style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #ef4444; padding: 6px 14px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-radius: 8px;">
                    <i data-lucide="file-text" style="width: 14px; height: 14px;"></i>
                    <span>Sale Record #{{ $property->latestSale->id }}</span>
                </a>
            @endif
        </div>
    @endif

    <!-- Compact Executive Dossier Header (Side-by-Side: Photo, Overview, Valuation) -->
    <div class="admin-card" style="margin-bottom: 20px; padding: 20px;">
        <div style="display: flex; gap: 24px; align-items: center; flex-wrap: wrap;">
            <!-- Compact Photo Thumbnail -->
            <div style="width: 220px; height: 160px; border-radius: 12px; overflow: hidden; position: relative; flex-shrink: 0; background: #111; border: 1px solid var(--border);">
                <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="{{ $property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; top: 10px; left: 10px;">
                    <span class="badge badge-{{ strtolower($property->status) === 'sold' ? 'danger' : (strtolower($property->status) === 'occupied' ? 'warning' : 'success') }}" style="font-size: 11px; padding: 4px 8px; font-weight: 800; text-transform: uppercase;">
                        {{ $property->status }}
                    </span>
                </div>
            </div>

            <!-- Middle: Title, Type, Category, Location -->
            <div style="flex: 1; min-width: 260px;">
                <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px; flex-wrap: wrap;">
                    <span style="font-size: 11px; font-weight: 700; color: var(--primary); background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.25); padding: 3px 8px; border-radius: 6px;">
                        #PRP-{{ sprintf('%04d', $property->id) }}
                    </span>
                    <span class="badge badge-info" style="font-size: 11px; padding: 3px 8px;">
                        {{ $property->property_type }}
                    </span>
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">
                        {{ $property->category }} &bull; {{ $property->type == 'Buy' ? 'For Sale' : ($property->type == 'Rent' ? 'For Rent' : 'Lease') }}
                    </span>
                </div>

                <h2 style="margin: 0 0 6px 0; font-size: 22px; font-weight: 800; color: var(--text-primary); line-height: 1.25;">
                    {{ $property->name }}
                </h2>

                <div style="display: flex; align-items: center; gap: 6px; color: var(--text-muted); font-size: 13px;">
                    <i data-lucide="map-pin" style="width: 14px; height: 14px; color: var(--primary); flex-shrink: 0;"></i>
                    <span>{{ $property->address }}, {{ $property->locality ? $property->locality.', ' : '' }}{{ $property->city }}</span>
                    @if($property->landmark)
                        <span style="color: var(--primary); font-size: 12px;">(Near {{ $property->landmark }})</span>
                    @endif
                </div>
            </div>

            <!-- Right: Inlined Valuation Box -->
            <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 12px; padding: 14px 20px; text-align: right; min-width: 220px;">
                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px;">
                    {{ $property->type == 'Buy' ? 'Sale Valuation' : ($property->type == 'Lease' ? 'Annual Lease' : 'Monthly Rental') }}
                </div>
                <div style="font-size: 24px; font-weight: 800; color: var(--primary); margin: 2px 0;">
                    {{ $property->formatted_price }}
                </div>
                @if($property->rent_price && $property->type == 'Buy')
                    <div style="font-size: 12px; color: var(--text-muted);">
                        Est. Rent: PKR {{ number_format($property->rent_price) }}/mo
                    </div>
                @else
                    <div style="font-size: 12px; color: #22c55e; font-weight: 600;">
                        0% Direct Brokerage
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Key Metrics Grid Bar (Above the Fold) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin-bottom: 20px;">
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Area &amp; Scale</div>
            <div style="font-size: 16px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->formatted_area }}</div>
        </div>
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Bedrooms</div>
            <div style="font-size: 16px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->bedrooms ?: 4 }} Beds</div>
        </div>
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Bathrooms</div>
            <div style="font-size: 16px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->bathrooms ?: 4 }} Baths</div>
        </div>
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Kitchens</div>
            <div style="font-size: 16px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->kitchens ?: 2 }} Fitted</div>
        </div>
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Storeys</div>
            <div style="font-size: 15px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->storey_description }}</div>
        </div>
        <div class="admin-card" style="padding: 14px; text-align: center;">
            <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Units Count</div>
            <div style="font-size: 16px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ $property->units->count() }} Configured</div>
        </div>
    </div>

    <!-- Structured Secondary Grid (Compact & Dense) -->
    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; align-items: start;">
        
        <!-- Left Side: Room Matrix, Amenities & Narrative -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            
            <!-- Pakistani Room Matrix -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="layout-grid" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Structural Room Matrix (Pakistani Standards)</span>
                    </h4>
                </div>
                <div style="padding: 18px 20px;">
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                        @php
                            $roomFeatures = [
                                ['label' => 'Drawing Room', 'val' => $property->drawing_room, 'text' => $property->drawing_room ? 'Formal' : 'Open'],
                                ['label' => 'Dining Room', 'val' => $property->dining_room, 'text' => $property->dining_room ? 'Formal' : 'Integrated'],
                                ['label' => 'Garage', 'val' => $property->garage, 'text' => $property->garage ? 'Dedicated' : 'Street'],
                                ['label' => 'Lawn / Garden', 'val' => $property->lawn, 'text' => $property->lawn ? 'Landscaped' : 'None'],
                                ['label' => 'Balcony', 'val' => $property->balcony, 'text' => $property->balcony ? 'Private' : 'None'],
                                ['label' => 'Servant Quarter', 'val' => $property->servant_quarter, 'text' => $property->servant_quarter ? 'Dedicated' : 'None'],
                            ];
                        @endphp
                        @foreach($roomFeatures as $rf)
                            <div style="padding: 10px 12px; border-radius: 8px; background: {{ $rf['val'] ? 'rgba(34, 197, 94, 0.08)' : 'rgba(255,255,255,0.02)' }}; border: 1px solid {{ $rf['val'] ? 'rgba(34, 197, 94, 0.25)' : 'var(--border)' }}; display: flex; align-items: center; gap: 8px;">
                                <i data-lucide="{{ $rf['val'] ? 'check' : 'minus' }}" style="width: 14px; height: 14px; color: {{ $rf['val'] ? '#22c55e' : 'var(--text-muted)' }};"></i>
                                <div>
                                    <div style="font-size: 10.5px; color: var(--text-muted); text-transform: uppercase;">{{ $rf['label'] }}</div>
                                    <div style="font-size: 12.5px; font-weight: 700; color: {{ $rf['val'] ? 'var(--text-primary)' : 'var(--text-muted)' }};">{{ $rf['text'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Architectural Narrative -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Architectural Overview &amp; Narrative</span>
                    </h4>
                </div>
                <div style="padding: 18px 20px; font-size: 13.5px; color: var(--text-secondary); line-height: 1.7;">
                    {{ $property->description ?: 'No narrative description recorded for this listing.' }}
                </div>
            </div>

            <!-- Available Units (if any) -->
            @if($property->units->count() > 0)
                <div class="admin-card">
                    <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary);">Configured Units ({{ $property->units->count() }})</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Unit #</th>
                                    <th>Beds / Baths</th>
                                    <th>Area</th>
                                    <th>Rent (PKR)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($property->units as $u)
                                    <tr>
                                        <td style="font-weight: 700;">{{ $u->unit_number }}</td>
                                        <td>{{ $u->bedrooms }} Bed &bull; {{ $u->bathrooms }} Bath</td>
                                        <td>{{ number_format($u->sqft) }} sq ft</td>
                                        <td style="color: var(--primary); font-weight: 700;">PKR {{ number_format($u->rent_amount) }}</td>
                                        <td>
                                            <span class="badge badge-success" style="font-size: 11px;">{{ ucfirst($u->status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Gallery Images (if any) -->
            @if(!empty($property->gallery_list))
                <div class="admin-card">
                    <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="images" style="width: 16px; height: 16px; color: var(--primary);"></i>
                            <span>Showcase Gallery Assets ({{ count($property->gallery_list) }})</span>
                        </h4>
                    </div>
                    <div style="padding: 16px 20px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px;">
                            @foreach($property->gallery_list as $img)
                                <a href="{{ $img }}" target="_blank" style="height: 85px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border); display: block;">
                                    <img src="{{ $img }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Side: Manager, Location & Inquiries -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            
            <!-- Assigned Manager Card -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="user-check" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Assigned Portfolio Manager</span>
                    </h4>
                </div>
                <div style="padding: 18px 20px;">
                    @if($property->manager)
                        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 14px;">
                            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(244,196,48,0.15); display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary); font-size: 17px; border: 1px solid rgba(244,196,48,0.3);">
                                {{ strtoupper(substr($property->manager->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-size: 15px; font-weight: 700; color: var(--text-primary);">{{ $property->manager->name }}</div>
                                <div style="font-size: 12px; color: var(--primary);">Certified Executive Manager</div>
                            </div>
                        </div>
                        <div style="font-size: 12.5px; color: var(--text-muted); display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <i data-lucide="mail" style="width: 14px; height: 14px; color: var(--primary);"></i>
                            <span>{{ $property->manager->email }}</span>
                        </div>
                        @if($property->manager->phone)
                            <div style="font-size: 12.5px; color: var(--text-muted); display: flex; align-items: center; gap: 8px;">
                                <i data-lucide="phone" style="width: 14px; height: 14px; color: var(--primary);"></i>
                                <span>{{ $property->manager->phone }}</span>
                            </div>
                        @endif
                    @else
                        <div style="color: var(--text-muted); font-size: 13px;">No manager assigned. Managed by Master Admin.</div>
                    @endif
                </div>
            <!-- Supporting Document Card -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="file-check" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Official Supporting Document</span>
                    </h4>
                </div>
                <div style="padding: 18px 20px;">
                    @if($property->document)
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                            <div>
                                <div style="font-weight: 700; font-size: 13.5px; color: var(--text-primary); margin-bottom: 2px;">
                                    {{ $property->document->filename }}
                                </div>
                                <div style="font-size: 11.5px; color: var(--text-muted);">
                                    PDF &bull; {{ $property->document->formatted_size }} &bull; Uploaded {{ $property->document->created_at?->format('d M, Y') }}
                                </div>
                            </div>
                            <a href="{{ route('admin.documents.download', $property->document->id) }}" class="btn btn-primary" style="padding: 7px 14px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border-radius: 8px;">
                                <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                                <span>Download PDF</span>
                            </a>
                        </div>
                    @else
                        <div style="color: var(--text-muted); font-size: 12.5px; display: flex; align-items: center; justify-content: space-between;">
                            <span>No supporting PDF attached.</span>
                            <a href="{{ route('admin.properties.edit', $property->id) }}" style="color: var(--primary); text-decoration: none; font-weight: 600; font-size: 12px;">+ Attach Document</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Geographic Details Card -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border);">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="map" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Geographic Metadata</span>
                    </h4>
                </div>
                <div style="padding: 16px 20px; font-size: 13px;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">City</span>
                        <strong style="color: var(--text-primary);">{{ $property->city }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Locality / Sector</span>
                        <strong style="color: var(--text-primary);">{{ $property->locality ?: 'Downtown / Prime' }}</strong>
                    </div>
                    @if($property->landmark)
                        <div style="display: flex; justify-content: space-between; padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid var(--border);">
                            <span style="color: var(--text-muted);">Landmark</span>
                            <strong style="color: var(--text-primary);">{{ $property->landmark }}</strong>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Province / State</span>
                        <strong style="color: var(--text-primary);">{{ $property->state ?: 'Pakistan' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Inquiries Summary Card -->
            <div class="admin-card">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="message-square" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Inquiries</span>
                    </h4>
                    <span class="badge badge-info" style="font-size: 11px;">{{ $property->inquiries->count() }} Leads</span>
                </div>
                <div style="padding: 16px 20px;">
                    @forelse($property->inquiries->take(3) as $inq)
                        <div style="padding: 10px 12px; border-radius: 8px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); margin-bottom: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <strong style="font-size: 12.5px; color: var(--text-primary);">{{ $inq->name }}</strong>
                                <span style="font-size: 11px; color: var(--text-muted);">{{ $inq->created_at->format('M d') }}</span>
                            </div>
                            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 3px;">{{ Str::limit($inq->message, 50) }}</div>
                        </div>
                    @empty
                        <div style="color: var(--text-muted); font-size: 12.5px; text-align: center; padding: 10px 0;">No inquiries received yet.</div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
@endsection
