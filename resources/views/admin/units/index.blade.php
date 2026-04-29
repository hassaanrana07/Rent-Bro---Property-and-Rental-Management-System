@extends('layouts.admin')

@section('title', 'Units')
@section('header', 'Unit Management')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">All Units</h3>
            <a href="{{ route('admin.units.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> Add Unit
            </a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Property</th>
                    <th>Type</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($units as $unit)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">Unit {{ $unit->unit_number }}</div>
                            <div style="font-size: 12px; color: var(--gray);">{{ $unit->bedrooms }} Bed | {{ $unit->bathrooms }}
                                Bath | {{ $unit->sqft }} sqft</div>
                        </td>
                        <td>{{ $unit->property->name }}</td>
                        <td style="text-transform: capitalize;">{{ $unit->type }}</td>
                        <td style="font-weight: 700; color: var(--primary);">${{ number_format($unit->rent_amount) }}/mo</td>
                        <td>
                            <span
                                class="badge badge-{{ $unit->status == 'available' ? 'success' : ($unit->status == 'occupied' ? 'warning' : 'danger') }}">
                                {{ ucfirst($unit->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                <a href="{{ route('admin.units.edit', $unit->id) }}" class="btn-action">
                                    <i data-lucide="edit-3"></i>
                                </a>
                                <form action="{{ route('admin.units.destroy', $unit->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this unit?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action"
                                        style="color: var(--primary); background: #FDECEB; border: none; cursor: pointer;">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @if($units->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray);">No units found. <a
                                href="{{ route('admin.units.create') }}">Add your first unit</a>.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
