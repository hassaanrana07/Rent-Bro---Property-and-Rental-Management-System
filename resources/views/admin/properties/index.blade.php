@extends('layouts.admin')

@section('title', 'Properties')
@section('header', 'Property Listings & Portfolio')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">All Properties ({{ $properties->count() }})</h3>
                <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Managed residential &amp; commercial estates</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <!-- Download Report Button Group -->
                <div style="position: relative; display: inline-block;">
                    <button type="button" class="btn" id="propReportDropdownBtn" onclick="togglePropReportMenu()" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 16px; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px; border-radius: 10px; cursor: pointer;">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Download Report</span>
                        <span id="selectedPropCountBadge" style="display: none; background: var(--primary); color: #000; padding: 2px 7px; border-radius: 999px; font-size: 11px; font-weight: 800;">0</span>
                        <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                    </button>
                    <div id="propReportMenu" style="display: none; position: absolute; right: 0; top: 105%; background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); z-index: 100; min-width: 190px; overflow: hidden;">
                        <a href="javascript:void(0)" onclick="downloadPropertyReport('pdf')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600; border-bottom: 1px solid var(--border);">
                            <i data-lucide="file-text" style="width: 15px; height: 15px; color: var(--primary);"></i>
                            <span>PDF Report</span>
                        </a>
                        <a href="javascript:void(0)" onclick="downloadPropertyReport('csv')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: #22c55e;"></i>
                            <span>CSV Spreadsheet</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.properties.create') }}" class="btn btn-primary" style="padding: 10px 20px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="plus" style="width: 17px; height: 17px;"></i>
                    <span>Add Property</span>
                </a>
            </div>
        </div>

        <!-- Dynamic Database Filters Toolbar -->
        <form method="GET" action="{{ route('admin.properties.index') }}" style="padding: 20px 30px; border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.015);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: center;">
                <!-- 1. Sold / Not Sold / Status Filter -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Status / Sold</label>
                    <select name="sold" class="admin-input" style="height: 40px; font-size: 12.5px;">
                        <option value="">All (Sold &amp; Active)</option>
                        <option value="sold" {{ request('sold') == 'sold' ? 'selected' : '' }}>Sold Properties Only</option>
                        <option value="not_sold" {{ request('sold') == 'not_sold' ? 'selected' : '' }}>Not Sold (Active Listings)</option>
                        <option value="available" {{ request('sold') == 'available' ? 'selected' : '' }}>Available for Lease/Sale</option>
                        <option value="occupied" {{ request('sold') == 'occupied' ? 'selected' : '' }}>Occupied / Rented</option>
                    </select>
                </div>

                <!-- 2. By Manager -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Manager</label>
                    <select name="manager_id" class="admin-input" style="height: 40px; font-size: 12.5px;">
                        <option value="">All Managers</option>
                        @foreach($managers as $mgr)
                            <option value="{{ $mgr->id }}" {{ request('manager_id') == $mgr->id ? 'selected' : '' }}>{{ $mgr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. By Location -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Location</label>
                    <select name="city" class="admin-input" style="height: 40px; font-size: 12.5px;">
                        <option value="">All Locations</option>
                        @foreach($locations as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 4. By Type -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Type</label>
                    <select name="type" class="admin-input" style="height: 40px; font-size: 12.5px;">
                        <option value="">All Types</option>
                        @foreach($types as $t)
                            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t == 'Buy' ? 'For Sale' : ($t == 'Rent' ? 'For Rent' : $t) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 5. By Category -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Category</label>
                    <select name="category" class="admin-input" style="height: 40px; font-size: 12.5px;">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 6. By Area (Min / Max) -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Area Scale</label>
                    <div style="display: flex; gap: 6px;">
                        <input type="number" name="min_area" class="admin-input" placeholder="Min Area" value="{{ request('min_area') }}" style="height: 40px; font-size: 12px; padding: 6px 10px;">
                        <input type="number" name="max_area" class="admin-input" placeholder="Max Area" value="{{ request('max_area') }}" style="height: 40px; font-size: 12px; padding: 6px 10px;">
                    </div>
                </div>

                <!-- 7. Search Keyword -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;">Search Keyword</label>
                    <input type="text" name="search" class="admin-input" placeholder="Name, address, locality..." value="{{ request('search') }}" style="height: 40px; font-size: 12.5px;">
                </div>

                <!-- Filter Actions -->
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: transparent; margin-bottom: 4px;">Action</label>
                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary" style="height: 40px; padding: 0 16px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; flex: 1; justify-content: center;">
                            <i data-lucide="filter" style="width: 15px; height: 15px;"></i>
                            <span>Filter</span>
                        </button>
                        @if(request()->hasAny(['sold', 'manager_id', 'city', 'type', 'category', 'min_area', 'max_area', 'search']))
                            <a href="{{ route('admin.properties.index') }}" class="btn" style="height: 40px; padding: 0 14px; font-size: 13px; background: rgba(239,68,68,0.12); color: #ef4444; border: 1px solid rgba(239,68,68,0.25); display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="Reset filters">
                                <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Active Filter Badges -->
            @if(request()->hasAny(['sold', 'manager_id', 'city', 'type', 'category', 'min_area', 'max_area', 'search']))
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 14px; flex-wrap: wrap; font-size: 12px;">
                    <span style="color: var(--text-muted); font-weight: 600;">Active Query:</span>
                    @if(request('sold'))
                        <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', request('sold'))) }}</span>
                    @endif
                    @if(request('manager_id') && ($m = $managers->firstWhere('id', request('manager_id'))))
                        <span class="badge badge-info">Manager: {{ $m->name }}</span>
                    @endif
                    @if(request('city'))
                        <span class="badge badge-info">Location: {{ request('city') }}</span>
                    @endif
                    @if(request('type'))
                        <span class="badge badge-info">Type: {{ request('type') }}</span>
                    @endif
                    @if(request('category'))
                        <span class="badge badge-info">Category: {{ request('category') }}</span>
                    @endif
                    @if(request('min_area') || request('max_area'))
                        <span class="badge badge-info">Area: {{ request('min_area', '0') }} - {{ request('max_area', 'Any') }}</span>
                    @endif
                    @if(request('search'))
                        <span class="badge badge-info">"{{ request('search') }}"</span>
                    @endif
                    <a href="{{ route('admin.properties.index') }}" style="color: #ef4444; text-decoration: none; font-weight: 700; margin-left: 6px;">Clear All &times;</a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 36px; text-align: center;">
                            <input type="checkbox" id="selectAllProps" onchange="toggleAllProps(this)" title="Select All" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                        </th>
                        <th>Property</th>
                        <th>Type / Category</th>
                        <th>Valuation / Rent</th>
                        <th>Area</th>
                        <th>Location</th>
                        <th>Manager</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" class="prop-checkbox" value="{{ $property->id }}" onchange="updatePropSelection()" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 48px; height: 48px; border-radius: 10px; overflow: hidden; background: #111; flex-shrink: 0; border: 1px solid var(--border);">
                                        <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.properties.show', $property->id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none;">
                                            {{ $property->name }}
                                        </a>
                                        <div style="font-size: 11.5px; color: var(--text-muted);">
                                            ID: #PRP-{{ sprintf('%04d', $property->id) }}
                                            @if($property->document)
                                                <span style="color: #22c55e; font-weight: 700; margin-left: 4px;">&bull; PDF Attached</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info" style="font-size: 11px; margin-bottom: 4px; display: inline-block;">
                                    {{ $property->type == 'Buy' ? 'For Sale' : ($property->type == 'Rent' ? 'For Rent' : 'Lease') }}
                                </span>
                                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $property->category }}</div>
                            </td>
                            <td>
                                <span style="font-weight: 700; color: var(--primary); font-size: 13.5px;">
                                    {{ $property->formatted_price }}
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: var(--text-primary);">{{ $property->formatted_area }}</span>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $property->bedrooms ?: '-' }} Beds &bull; {{ $property->bathrooms ?: '-' }} Baths</div>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-primary);">{{ $property->city }}</div>
                                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $property->locality ?: 'Prime Sector' }}</div>
                            </td>
                            <td>
                                <span style="font-size: 13px; color: var(--text-primary);">{{ $property->manager->name ?? 'Unassigned' }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $property->status == 'available' || $property->status == 'for_rent' || $property->status == 'for_sale' ? 'success' : ($property->status == 'sold' ? 'danger' : 'warning') }}" style="text-transform: capitalize; font-size: 11px;">
                                    {{ str_replace('_', ' ', $property->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                    <!-- Download Report PDF Action -->
                                    <a href="{{ route('admin.reports.export-properties', ['ids' => $property->id, 'format' => 'pdf']) }}" target="_blank" class="btn-action" title="Download Property Report (PDF)" style="color: var(--primary);">
                                        <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                                    </a>

                                    @if($property->document)
                                        <a href="{{ route('admin.documents.download', $property->document->id) }}" class="btn-action" title="Download Attached Document (PDF)" style="color: #22c55e;">
                                            <i data-lucide="file-check" style="width: 15px; height: 15px;"></i>
                                        </a>
                                    @endif

                                    <!-- Dedicated View Action -->
                                    <a href="{{ route('admin.properties.show', $property->id) }}" class="btn-action" title="View Property Details" style="color: var(--primary); background: rgba(244,196,48,0.1);">
                                        <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <a href="{{ route('properties.show', $property->id) }}" target="_blank" class="btn-action" title="View on Storefront">
                                        <i data-lucide="external-link" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn-action" title="Edit Property">
                                        <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    @if(strtolower($property->status) !== 'sold')
                                        <a href="{{ route('admin.sales.create', ['property_id' => $property->id]) }}" class="btn-action" title="Record Sale" style="color: #22c55e; background: rgba(34,197,94,0.1);">
                                            <i data-lucide="badge-dollar-sign" style="width: 15px; height: 15px;"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST"
                                        onsubmit="return confirm('Permanently delete this property?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="color: #ef4444; background: rgba(239,68,68,0.1); border: none; cursor: pointer;" title="Delete Property">
                                            <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                No properties found in portfolio. <a href="{{ route('admin.properties.create') }}" style="color: var(--primary);">Add your first property</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function togglePropReportMenu() {
            const menu = document.getElementById('propReportMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('propReportDropdownBtn');
            const menu = document.getElementById('propReportMenu');
            if (dropdown && menu && !dropdown.contains(e.target) && !menu.contains(e.target)) {
                menu.style.display = 'none';
            }
        });

        function toggleAllProps(master) {
            const checkboxes = document.querySelectorAll('.prop-checkbox');
            checkboxes.forEach(cb => cb.checked = master.checked);
            updatePropSelection();
        }

        function updatePropSelection() {
            const checked = document.querySelectorAll('.prop-checkbox:checked');
            const badge = document.getElementById('selectedPropCountBadge');
            if (badge) {
                if (checked.length > 0) {
                    badge.innerText = checked.length;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function getSelectedPropertyIds() {
            const checked = Array.from(document.querySelectorAll('.prop-checkbox:checked')).map(cb => cb.value);
            return checked.length ? checked.join(',') : '';
        }

        function downloadPropertyReport(format) {
            const ids = getSelectedPropertyIds();
            const url = new URL("{{ route('admin.reports.export-properties') }}", window.location.origin);
            if (ids) {
                url.searchParams.set('ids', ids);
            }
            url.searchParams.set('format', format);
            
            const menu = document.getElementById('propReportMenu');
            if (menu) menu.style.display = 'none';

            if (format === 'pdf') {
                window.open(url.toString(), '_blank');
            } else {
                window.location.href = url.toString();
            }
        }
    </script>
        </div>
    </div>
@endsection
