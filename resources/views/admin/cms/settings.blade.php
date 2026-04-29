@extends('layouts.admin')

@section('title', 'Site Settings')
@section('header', 'Global System Configuration')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px; border-bottom: 1px solid var(--border);">
            <h3 style="margin: 0;">Configuration Panels</h3>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" style="padding: 24px;">
            @csrf

            @foreach($settings as $group => $items)
                <div style="margin-bottom: 40px;">
                    <h4
                        style="text-transform: uppercase; font-size: 14px; letter-spacing: 1px; color: var(--primary); margin-bottom: 20px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">
                        {{ $group }} Settings
                    </h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        @foreach($items as $setting)
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; text-transform: capitalize;">
                                    {{ str_replace('_', ' ', $setting->key) }}
                                </label>
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                    class="admin-input">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div style="margin-top: 40px; border-top: 1px solid var(--border); padding-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">
                    <i data-lucide="save" style="width: 18px; margin-right: 8px;"></i> Save All Settings
                </button>
            </div>
        </form>
    </div>
@endsection
