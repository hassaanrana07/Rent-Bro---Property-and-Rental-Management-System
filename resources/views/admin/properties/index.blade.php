@extends('layouts.admin')

@section('title', 'Properties')
@section('header', 'Property Listings')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Main properties</h3>
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> Add Property
            </a>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Manager</th>
                        <th>Units</th>
                        <th>Location</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($properties as $property)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    @if($property->image)
                                        <img src="{{ $property->image }}"
                                            style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid #eee;">
                                    @else
                                        <div style="width: 50px; height: 50px; border-radius: 10px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px;">
                                            {{ substr($property->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight: 700;">{{ $property->name }}</div>
                                        <div style="font-size: 12px; color: var(--gray);">ID: #PRP-{{ $property->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $property->manager->name ?? 'Unassigned' }}</td>
                            <td><span class="badge badge-success">{{ $property->units_count }} Units</span></td>
                            <td>{{ $property->city }}, {{ $property->state }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                    <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn-action">
                                        <i data-lucide="edit-3"></i>
                                    </a>
                                    <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST"
                                        onsubmit="return confirm('Delete this property and all its units?')">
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
                    @if($properties->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--gray);">No properties found. <a
                                    href="{{ route('admin.properties.create') }}">Add your first property</a>.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
