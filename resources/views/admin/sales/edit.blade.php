@extends('layouts.admin')

@section('title', 'Edit Property Sale')
@section('header', 'Edit Property Sale Deal')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.sales.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Sales Registry</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 860px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Edit Sale Contract #SALE-{{ sprintf('%04d', $sale->id) }}</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">
                Update transaction details, buyer particulars, closing value, or attached agreements.
            </p>
        </div>

        @if($errors->any())
            <div style="margin: 24px 30px 0 30px; padding: 16px 20px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; font-size: 13.5px;">
                <div style="font-weight: 700; margin-bottom: 6px;">Please correct the errors below:</div>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.sales.update', $sale->id) }}" method="POST" enctype="multipart/form-data" style="padding: 30px;">
            @csrf
            @method('PUT')

            <!-- Property Info Display -->
            <div style="margin-bottom: 28px; padding: 16px 20px; border-radius: 10px; background: rgba(244, 196, 48, 0.07); border: 1px solid rgba(244, 196, 48, 0.25);">
                <div style="font-weight: 700; font-size: 14px; color: var(--primary);">Property: {{ $sale->property->name ?? 'Real Estate Asset' }}</div>
                <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Location: {{ $sale->property->city ?? 'N/A' }} &bull; Original Asking Price: {{ $sale->formatted_original_price }}</div>
            </div>

            <!-- Managing Agent -->
            <div style="margin-bottom: 24px;">
                <label class="form-label">Managing Agent / Officer</label>
                <select name="manager_id" class="admin-input">
                    <option value="">Property Assigned Manager</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" {{ old('manager_id', $sale->manager_id) == $manager->id ? 'selected' : '' }}>
                            {{ $manager->name }} ({{ $manager->role->name ?? 'Executive' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Buyer Details -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">Buyer Details</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px;">
                    <div>
                        <label class="form-label">Buyer Full Name *</label>
                        <input type="text" name="buyer_name" value="{{ old('buyer_name', $sale->buyer_name) }}" required class="admin-input">
                    </div>
                    <div>
                        <label class="form-label">Buyer Email Address *</label>
                        <input type="email" name="buyer_email" value="{{ old('buyer_email', $sale->buyer_email) }}" required class="admin-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">Buyer Contact Phone *</label>
                    <input type="text" name="buyer_phone" value="{{ old('buyer_phone', $sale->buyer_phone) }}" required class="admin-input">
                </div>
            </div>

            <!-- Financial Settlement -->
            <div style="margin-bottom: 28px;">
                <h4 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--primary); margin: 0 0 16px 0;">Financial Details</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label">Final Agreed Sale Price (PKR) *</label>
                        <input type="number" step="0.01" name="final_sale_price" value="{{ old('final_sale_price', $sale->final_sale_price) }}" required class="admin-input">
                    </div>
                    <div>
                        <label class="form-label">Transaction Closing Date *</label>
                        <input type="date" name="sale_date" value="{{ old('sale_date', $sale->sale_date ? $sale->sale_date->format('Y-m-d') : '') }}" required class="admin-input">
                    </div>
                </div>
            </div>

            <!-- Notes & Supporting Documents -->
            <div style="margin-bottom: 28px;">
                <label class="form-label">Internal Deal Notes / Special Terms</label>
                <textarea name="notes" rows="3" class="admin-input">{{ old('notes', $sale->notes) }}</textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label class="form-label">Replace Supporting Agreement (Optional PDF, Max 10MB)</label>
                <input type="file" name="document" accept=".pdf" class="admin-input">
                @if($sale->document)
                    <div style="margin-top: 8px; font-size: 12px; color: var(--text-muted);">
                        Current file: <a href="{{ route('admin.documents.download', $sale->document->id) }}" style="color: var(--primary);">{{ $sale->document->filename }}</a>
                    </div>
                @endif
            </div>

            <div style="display: flex; gap: 14px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--border); padding-top: 20px;">
                <a href="{{ route('admin.sales.index') }}" class="btn" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 20px;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
