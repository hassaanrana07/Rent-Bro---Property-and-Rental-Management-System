@extends('layouts.admin')

@section('title', 'Sale Record #' . $sale->id)
@section('header', 'Property Sale Contract #' . $sale->id)

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <a href="{{ route('admin.sales.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Sales Registry</span>
        </a>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            @if($sale->property)
                <a href="{{ route('admin.properties.show', $sale->property_id) }}" class="btn" style="background: rgba(255,255,255,0.06); border: 1px solid var(--border); color: var(--text-primary); padding: 8px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i data-lucide="building-2" style="width: 15px; height: 15px; color: var(--primary);"></i>
                    <span>View Property</span>
                </a>
            @endif
            <a href="{{ route('admin.reports.sales.export', ['ids' => $sale->id, 'format' => 'pdf']) }}" target="_blank" class="btn" style="background: rgba(244,196,48,0.1); border: 1px solid rgba(244,196,48,0.3); color: var(--primary); padding: 8px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                <span>Download Report (PDF)</span>
            </a>
            <a href="{{ route('admin.reports.sales.export', ['ids' => $sale->id, 'format' => 'csv']) }}" class="btn" style="background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #22c55e; padding: 8px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
                <span>Download CSV</span>
            </a>
            <a href="{{ route('admin.sales.receipt', $sale->id) }}" target="_blank" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="receipt" style="width: 15px; height: 15px;"></i>
                <span>Official Receipt</span>
            </a>
            <button onclick="window.print()" class="btn" style="background: rgba(255,255,255,0.06); border: 1px solid var(--border); color: var(--text-primary); padding: 8px 16px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                <i data-lucide="printer" style="width: 15px; height: 15px;"></i>
                <span>Print Dossier</span>
            </button>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 24px;">
        <!-- Left Column: Property & Financial Comparison -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Property Snapshot Card -->
            <div class="admin-card">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="building-2" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        <span>Transacted Real Estate</span>
                    </h3>
                    <span class="badge badge-danger" style="font-size: 11px;">SOLD</span>
                </div>

                <div style="padding: 24px;">
                    @if($sale->property)
                        <div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 20px;">
                            @if($sale->property->image)
                                <img src="{{ $sale->property->image }}" alt="{{ $sale->property->name }}" style="width: 110px; height: 90px; border-radius: 10px; object-fit: cover; border: 1px solid var(--border);">
                            @endif
                            <div>
                                <h4 style="margin: 0 0 6px 0; font-size: 18px; font-weight: 800; color: var(--text-primary);">
                                    {{ $sale->property->name }}
                                </h4>
                                <div style="font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                                    <i data-lucide="map-pin" style="width: 14px; height: 14px; color: var(--primary);"></i>
                                    <span>{{ $sale->property->address }}, {{ $sale->property->city }}</span>
                                </div>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <span class="badge badge-info" style="font-size: 11px;">{{ $sale->property->category }}</span>
                                    <span class="badge badge-info" style="font-size: 11px;">{{ $sale->property->property_type }}</span>
                                    <span class="badge badge-warning" style="font-size: 11px;">{{ $sale->property->area }} {{ $sale->property->area_unit }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div style="padding: 20px; color: var(--text-muted); font-style: italic;">
                            Property record has been archived or removed from current inventory.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Financial Analysis Card -->
            <div class="admin-card">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="calculator" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        <span>Price &amp; Valuation Reconciliation</span>
                    </h3>
                </div>

                <div style="padding: 24px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                        <div style="padding: 16px; border-radius: 10px; background: rgba(255,255,255,0.03); border: 1px solid var(--border);">
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Original Listed Price</div>
                            <div style="font-size: 20px; font-weight: 800; color: var(--text-secondary); margin-top: 6px;">
                                {{ $sale->formatted_original_price }}
                            </div>
                        </div>

                        <div style="padding: 16px; border-radius: 10px; background: rgba(244,196,48,0.08); border: 1px solid rgba(244,196,48,0.3);">
                            <div style="font-size: 12px; color: var(--primary); text-transform: uppercase; font-weight: 700;">Final Agreed Sale Price</div>
                            <div style="font-size: 22px; font-weight: 800; color: var(--primary); margin-top: 6px;">
                                {{ $sale->formatted_final_sale_price }}
                            </div>
                        </div>
                    </div>

                    @php
                        $diff = (float)$sale->final_sale_price - (float)$sale->original_price;
                    @endphp
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-radius: 8px; background: rgba(255,255,255,0.02); border: 1px solid var(--border);">
                        <span style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Price Variance / Negotiation Margin</span>
                        <span style="font-weight: 700; font-size: 14px; color: {{ $diff >= 0 ? '#22c55e' : '#f59e0b' }};">
                            {{ $diff >= 0 ? '+' : '' }}PKR {{ number_format($diff) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Legal Remarks / Notes -->
            @if($sale->notes)
                <div class="admin-card">
                    <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="file-text" style="width: 18px; height: 18px; color: var(--primary);"></i>
                            <span>Transaction Remarks &amp; Terms</span>
                        </h3>
                    </div>
                    <div style="padding: 24px; font-size: 13.5px; color: var(--text-secondary); line-height: 1.6; white-space: pre-line;">
                        {{ $sale->notes }}
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Buyer & Audit Info -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Buyer Information Card -->
            <div class="admin-card">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="user-check" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        <span>Buyer Dossier (Private)</span>
                    </h3>
                </div>

                <div style="padding: 24px;">
                    <div style="margin-bottom: 18px;">
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Buyer Full Name</div>
                        <div style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 4px;">{{ $sale->buyer_name }}</div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Email Address</div>
                        <div style="font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-top: 4px; display: flex; align-items: center; gap: 6px;">
                            <i data-lucide="mail" style="width: 14px; height: 14px; color: var(--primary);"></i>
                            <a href="mailto:{{ $sale->buyer_email }}" style="color: var(--primary); text-decoration: none;">{{ $sale->buyer_email }}</a>
                        </div>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Phone Number</div>
                        <div style="font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-top: 4px; display: flex; align-items: center; gap: 6px;">
                            <i data-lucide="phone" style="width: 14px; height: 14px; color: var(--primary);"></i>
                            <a href="tel:{{ $sale->buyer_phone }}" style="color: var(--text-primary); text-decoration: none;">{{ $sale->buyer_phone }}</a>
                        </div>
                    </div>

                    <div style="padding: 12px 14px; border-radius: 8px; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); font-size: 11.5px; color: var(--text-muted); display: flex; gap: 8px; align-items: center;">
                        <i data-lucide="lock" style="width: 14px; height: 14px; color: #3b82f6; flex-shrink: 0;"></i>
                        <span>This buyer profile is never exposed on the public portal.</span>
                    </div>
                </div>
            </div>

            <!-- Transaction Audit Card -->
            <div class="admin-card">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="shield" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        <span>Audit &amp; Broker Record</span>
                    </h3>
                </div>

                <div style="padding: 24px;">
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Closing Officer / Manager</div>
                        <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 4px;">
                            {{ $sale->manager->name ?? 'Executive Portfolio Officer' }}
                        </div>
                        @if($sale->manager)
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $sale->manager->email }}</div>
                        @endif
                    </div>

                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Execution Date</div>
                        <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 4px;">
                            {{ \Carbon\Carbon::parse($sale->sale_date)->format('F d, Y') }}
                        </div>
                    </div>

                    <div>
                        <div style="font-size: 11.5px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">System Timestamp</div>
                        <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 4px;">
                            {{ $sale->created_at->format('Y-m-d H:i:s') }} (UTC)
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supporting Document Card (if attached) -->
            @if($sale->document)
                <div class="admin-card">
                    <div style="padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="file-check" style="width: 18px; height: 18px; color: #22c55e;"></i>
                            <span>Official Contract Document</span>
                        </h3>
                        <span class="badge badge-success" style="font-size: 11px;">VERIFIED PDF</span>
                    </div>
                    <div style="padding: 24px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; border-radius: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--border);">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(239, 68, 68, 0.12); color: #ef4444; display: flex; align-items: center; justify-content: center;">
                                    <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
                                </div>
                                <div>
                                    <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary); word-break: break-all;">
                                        {{ $sale->document->filename }}
                                    </div>
                                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                                        PDF &bull; {{ $sale->document->formatted_size }} &bull; Uploaded {{ $sale->document->created_at?->format('d M, Y') }}
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.documents.download', $sale->document->id) }}" class="btn btn-primary" style="padding: 7px 14px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border-radius: 8px;">
                                <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                                <span>Download</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
