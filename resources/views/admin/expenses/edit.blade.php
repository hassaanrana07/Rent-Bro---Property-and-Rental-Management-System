@extends('layouts.admin')

@section('title', 'Edit Operating Expense')
@section('header', 'Edit Operating Expense')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.expenses.index') }}" class="btn-action" style="display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back to Expenses Ledger</span>
        </a>
    </div>

    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Edit Operating Expense Record</h3>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted);">
                Update disbursement details, category, or associated property.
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

        <form action="{{ route('admin.expenses.update', $expense->id) }}" method="POST" style="padding: 30px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 22px;">
                <label class="form-label">Expense Title / Description *</label>
                <input type="text" name="title" value="{{ old('title', $expense->title) }}" required class="admin-input">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Category *</label>
                    <select name="category" required class="admin-input">
                        @foreach(['Maintenance' => 'Maintenance & Repairs', 'Operations' => 'Facility Operations', 'Utilities' => 'Utilities (Power / Water)', 'Taxes & Legal' => 'Taxes & Municipal Fees', 'Marketing' => 'Marketing & Staging', 'Management Fee' => 'Management Fee', 'Renovation' => 'Renovation', 'Other' => 'Other'] as $catVal => $catLabel)
                            <option value="{{ $catVal }}" {{ old('category', $expense->category) == $catVal ? 'selected' : '' }}>{{ $catLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Associated Property (Optional)</label>
                    <select name="property_id" class="admin-input">
                        <option value="">-- General / Corporate Overhead --</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ old('property_id', $expense->property_id) == $prop->id ? 'selected' : '' }}>
                                {{ $prop->name }} ({{ $prop->city }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                    <label class="form-label">Amount (PKR) *</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" required class="admin-input">
                </div>

                <div>
                    <label class="form-label">Expense Date *</label>
                    <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '') }}" required class="admin-input">
                </div>
            </div>

            <div style="margin-bottom: 22px;">
                <label class="form-label">Managing Officer / Approver</label>
                <select name="recorded_by" class="admin-input">
                    <option value="">Current Administrator</option>
                    @foreach($teamMembers as $user)
                        <option value="{{ $user->id }}" {{ old('recorded_by', $expense->recorded_by) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->role->name ?? 'Executive' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 28px;">
                <label class="form-label">Notes & Remarks</label>
                <textarea name="notes" rows="3" class="admin-input">{{ old('notes', $expense->notes) }}</textarea>
            </div>

            <div style="display: flex; gap: 14px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--border); padding-top: 20px;">
                <a href="{{ route('admin.expenses.index') }}" class="btn" style="background: var(--nav-item-hover-bg); border: 1px solid var(--border); color: var(--text-primary); padding: 10px 20px;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Update Expense</button>
            </div>
        </form>
    </div>
@endsection
