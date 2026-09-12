@extends('layouts.admin')

@section('title', 'Sales Management')
@section('header', 'Property Sales & Transactions')

@section('content')
    <!-- KPI Summary Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 24px;">
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <div style="color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Properties Sold</div>
                    <div style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin-top: 8px;">{{ number_format($totalSalesCount) }}</div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(34, 197, 94, 0.12); display: flex; align-items: center; justify-content: center; color: #22c55e;">
                    <i data-lucide="check-check" style="width: 22px; height: 22px;"></i>
                </div>
            </div>
            <div style="margin-top: 12px; font-size: 12px; color: var(--text-muted);">
                Successfully closed contracts
            </div>
        </div>

        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <div style="color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Sales Volume</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--primary); margin-top: 8px;">PKR {{ number_format($totalSalesVolume) }}</div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(244, 196, 48, 0.12); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i data-lucide="badge-dollar-sign" style="width: 22px; height: 22px;"></i>
                </div>
            </div>
            <div style="margin-top: 12px; font-size: 12px; color: var(--text-muted);">
                Cumulative gross realization
            </div>
        </div>

        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <div style="color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Average Sale Price</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--text-primary); margin-top: 8px;">PKR {{ number_format($averageSalePrice) }}</div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(59, 130, 246, 0.12); display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <i data-lucide="trending-up" style="width: 22px; height: 22px;"></i>
                </div>
            </div>
            <div style="margin-top: 12px; font-size: 12px; color: var(--text-muted);">
                Per closed real-estate transaction
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="admin-card">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Sales Registry</h3>
                <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Audited purchase contracts, final sales values, and buyer records</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <!-- Advance Revenue Analysis Button -->
                <a href="{{ route('admin.reports.sales-revenue') }}" class="btn" style="background: rgba(244,196,48,0.1); border: 1px solid rgba(244,196,48,0.3); color: var(--primary); padding: 10px 16px; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px; border-radius: 10px; text-decoration: none;">
                    <i data-lucide="line-chart" style="width: 16px; height: 16px;"></i>
                    <span>Revenue Analysis</span>
                </a>

                <!-- Download Report Dropdown -->
                <div style="position: relative; display: inline-block;">
                    <button type="button" class="btn" id="saleReportDropdownBtn" onclick="toggleSaleReportMenu()" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 16px; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px; border-radius: 10px; cursor: pointer;">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <span>Download Report</span>
                        <span id="selectedSaleCountBadge" style="display: none; background: var(--primary); color: #000; padding: 2px 7px; border-radius: 999px; font-size: 11px; font-weight: 800;">0</span>
                        <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                    </button>
                    <div id="saleReportMenu" style="display: none; position: absolute; right: 0; top: 105%; background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); z-index: 100; min-width: 190px; overflow: hidden;">
                        <a href="javascript:void(0)" onclick="downloadSalesReport('pdf')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600; border-bottom: 1px solid var(--border);">
                            <i data-lucide="file-text" style="width: 15px; height: 15px; color: var(--primary);"></i>
                            <span>PDF Report</span>
                        </a>
                        <a href="javascript:void(0)" onclick="downloadSalesReport('csv')" style="display: flex; align-items: center; gap: 8px; padding: 11px 16px; color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px; color: #22c55e;"></i>
                            <span>CSV Spreadsheet</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.sales.create') }}" class="btn btn-primary" style="padding: 10px 20px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Record New Sale</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 36px; text-align: center;">
                            <input type="checkbox" id="selectAllSales" onchange="toggleAllSales(this)" title="Select All" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                        </th>
                        <th>Property</th>
                        <th>Sale Date</th>
                        <th>Buyer Information</th>
                        <th>Original Listed</th>
                        <th>Final Sale Price</th>
                        <th>Variance</th>
                        <th>Manager</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        @php
                            $diff = (float) $sale->final_sale_price - (float) $sale->original_price;
                        @endphp
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" class="sale-checkbox" value="{{ $sale->id }}" onchange="updateSelectedSales()" style="accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    @if($sale->property && $sale->property->image)
                                        <img src="{{ $sale->property->image }}" alt="" style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);">
                                    @else
                                        <div style="width: 44px; height: 44px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); color: var(--text-muted);">
                                            <i data-lucide="building-2" style="width: 20px; height: 20px;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        @if($sale->property)
                                            <a href="{{ route('admin.properties.show', $sale->property_id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                                <span>{{ $sale->property->name }}</span>
                                                <i data-lucide="external-link" style="width: 12px; height: 12px; color: var(--text-muted);"></i>
                                            </a>
                                            <div style="font-size: 11.5px; color: var(--text-muted);">
                                                {{ $sale->property->city }} &bull; {{ $sale->property->category }}
                                            </div>
                                        @else
                                            <span style="font-weight: 600; color: var(--text-muted);">Property #{{ $sale->property_id }} (Archived)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y') }}
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-primary); font-size: 13.5px;">{{ $sale->buyer_name }}</div>
                                <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                    <i data-lucide="mail" style="width: 11px; height: 11px;"></i>
                                    <span>{{ $sale->buyer_email }}</span>
                                </div>
                                <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 4px; margin-top: 1px;">
                                    <i data-lucide="phone" style="width: 11px; height: 11px;"></i>
                                    <span>{{ $sale->buyer_phone }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-secondary); text-decoration: line-through;">
                                    {{ $sale->formatted_original_price }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 800; color: var(--primary); font-size: 14px;">
                                    {{ $sale->formatted_final_sale_price }}
                                </div>
                            </td>
                            <td>
                                @if($diff == 0)
                                    <span class="badge badge-info" style="font-size: 10.5px;">At Asking</span>
                                @elseif($diff > 0)
                                    <span class="badge badge-success" style="font-size: 10.5px;">+{{ number_format($diff) }}</span>
                                @else
                                    <span class="badge badge-warning" style="font-size: 10.5px;">{{ number_format($diff) }}</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 12.5px; font-weight: 600; color: var(--text-primary);">
                                    {{ $sale->manager->name ?? 'Direct Executive' }}
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    @if($sale->document)
                                        <a href="{{ route('admin.documents.download', $sale->document->id) }}" class="btn-action" title="Download Attached Contract (PDF)" style="color: #22c55e; background: rgba(34,197,94,0.1);">
                                            <i data-lucide="file-check" style="width: 15px; height: 15px;"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.reports.sales.export', ['ids' => $sale->id, 'format' => 'pdf']) }}" target="_blank" class="btn-action" title="Download Sale Report (PDF)" style="color: var(--primary); background: rgba(244,196,48,0.1);">
                                        <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <a href="{{ route('admin.reports.sales.export', ['ids' => $sale->id, 'format' => 'csv']) }}" class="btn-action" title="Download Sale CSV" style="color: #3b82f6; background: rgba(59,130,246,0.1);">
                                        <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <!-- Official Sale Receipt Button -->
                                    <a href="{{ route('admin.sales.receipt', $sale->id) }}" class="btn-action" title="View &amp; Print Official Sale Receipt" target="_blank" style="color: #22c55e; background: rgba(34,197,94,0.1);">
                                        <i data-lucide="receipt" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <!-- Edit Sale Deal -->
                                    <a href="{{ route('admin.sales.edit', $sale->id) }}" class="btn-action" title="Edit Sale Record" style="color: #38bdf8; background: rgba(56,189,248,0.1);">
                                        <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <!-- Delete Sale Deal -->
                                    <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel and delete this sale? The property status will be restored to Available.');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" title="Delete Sale Record" style="color: #ef4444; background: rgba(239,68,68,0.1); border: none; cursor: pointer;">
                                            <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                No property sales recorded yet. <a href="{{ route('admin.sales.create') }}" style="color: var(--primary);">Record your first sale</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $sales->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    <script>
        function toggleSaleReportMenu() {
            const menu = document.getElementById('saleReportMenu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('saleReportDropdownBtn');
            const menu = document.getElementById('saleReportMenu');
            if (dropdown && menu && !dropdown.contains(e.target) && !menu.contains(e.target)) {
                menu.style.display = 'none';
            }
        });

        function toggleAllSales(master) {
            const checkboxes = document.querySelectorAll('.sale-checkbox');
            checkboxes.forEach(cb => cb.checked = master.checked);
            updateSelectedSales();
        }

        function updateSelectedSales() {
            const checked = document.querySelectorAll('.sale-checkbox:checked');
            const badge = document.getElementById('selectedSaleCountBadge');
            if (badge) {
                if (checked.length > 0) {
                    badge.textContent = checked.length;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function downloadSalesReport(format) {
            const checked = Array.from(document.querySelectorAll('.sale-checkbox:checked')).map(cb => cb.value);
            let url = "{{ route('admin.reports.sales.export') }}?format=" + encodeURIComponent(format);

            if (checked.length > 0) {
                url += "&ids=" + encodeURIComponent(checked.join(','));
            }

            if (format === 'pdf') {
                window.open(url, '_blank');
            } else {
                window.location.href = url;
            }

            const menu = document.getElementById('saleReportMenu');
            if (menu) menu.style.display = 'none';
        }
    </script>
@endsection
