@extends('layouts.admin')

@section('title', 'Log Operating Expense')
@section('header', 'Log Operating Expense')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.expenses.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Expenses Ledger</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Record New Operating Expense</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">
                Track maintenance, property utilities, marketing, or general operational overhead.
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

        <form action="{{ route('admin.expenses.store') }}" method="POST" style="padding: 30px;">
            @csrf

            <div style="margin-bottom: 22px;">
                <label class="form-label">Expense Title / Description *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Generator Maintenance & Diesel Refill" class="admin-input">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Category *</label>
                    <select name="category" required class="admin-input">
                        <option value="Maintenance" {{ old('category') == 'Maintenance' ? 'selected' : '' }}>Maintenance & Repairs</option>
                        <option value="Operations" {{ old('category') == 'Operations' ? 'selected' : '' }}>Facility Operations</option>
                        <option value="Utilities" {{ old('category') == 'Utilities' ? 'selected' : '' }}>Utilities (Power / Water)</option>
                        <option value="Taxes & Legal" {{ old('category') == 'Taxes & Legal' ? 'selected' : '' }}>Taxes & Municipal Fees</option>
                        <option value="Marketing" {{ old('category') == 'Marketing' ? 'selected' : '' }}>Marketing & Staging</option>
                        <option value="Management Fee" {{ old('category') == 'Management Fee' ? 'selected' : '' }}>Management Fee</option>
                        <option value="Renovation" {{ old('category') == 'Renovation' ? 'selected' : '' }}>Renovation</option>
                        <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Associated Property (Optional)</label>
                    <select name="property_id" class="admin-input">
                        <option value="">-- General / Corporate Overhead --</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ old('property_id') == $prop->id ? 'selected' : '' }}>
                                {{ $prop->name }} ({{ $prop->city }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Amount (PKR) *</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required placeholder="e.g. 85000" class="admin-input">
                </div>

                <div>
                    <label class="form-label">Expense Date *</label>
                    <input type="date" name="expense_date" value="{{ old('expense_date', date('Y-m-d')) }}" required class="admin-input">
                </div>
            </div>

            <div style="margin-bottom: 22px;">
                <label class="form-label">Managing Officer / Approver</label>
                <select name="recorded_by" class="admin-input">
                    <option value="">Current Administrator</option>
                    @foreach($teamMembers as $user)
                        <option value="{{ $user->id }}" {{ old('recorded_by') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->role->name ?? 'Executive' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 28px;">
                <label class="form-label">Notes & Remarks</label>
                <textarea name="notes" rows="3" placeholder="Additional details, invoice numbers, contractor name..." class="admin-input">{{ old('notes') }}</textarea>
            </div>

            <div style="display: flex; gap: 14px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--border); padding-top: 20px;">
                <a href="{{ route('admin.expenses.index') }}" class="btn" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 20px;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Log Expense</button>
            </div>
        </form>
    </div>
@endsection
