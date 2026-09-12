@extends('layouts.admin')

@section('title', 'CMS Manager')
@section('header', 'Content Management System')

@section('content')
    <div class="reveal">
        <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 5px; color: var(--text-primary);">Manage Site Content</h2>
                <p style="color: var(--text-muted); margin: 0;">Control every section and block of your website from one unified panel.</p>
            </div>
            <div style="display: flex; gap: 12px; align-items: center;">
                <a href="{{ route('admin.settings.index') }}" class="btn"
                    style="background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="settings" style="width: 17px; height: 17px; color: var(--primary);"></i>
                    <span>Site Settings</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-primary"
                    style="display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="external-link" style="width: 17px; height: 17px;"></i>
                    <span>Visit Website</span>
                </a>
            </div>
        </div>

        @php
            $pages = $sections->groupBy('page');
        @endphp

        @foreach($pages as $pageName => $pageSections)
            <div class="admin-card" style="margin-bottom: 35px; border-top: 4px solid var(--primary);">
                <div
                    style="padding: 20px 24px; border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div
                            style="width: 42px; height: 42px; border-radius: 10px; background: rgba(244,196,48,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; text-transform: capitalize; font-size: 19px; font-weight: 700; color: var(--text-primary);">{{ $pageName }} Page</h3>
                            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">{{ $pageSections->count() }} configurable sections</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.cms.preview', $pageName) }}" target="_blank" class="btn-action"
                        style="font-size: 12px; padding: 7px 14px;">
                        <i data-lucide="eye" style="width: 14px; height: 14px; color: var(--primary);"></i>
                        <span>Preview Page</span>
                    </a>
                </div>

                <div style="padding: 0;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 320px;">Section Name</th>
                                <th>Blocks</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pageSections as $section)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700; color: var(--text-primary); font-size: 14px;">
                                            {{ strip_tags($section->title ?: $section->section_key) }}
                                        </div>
                                        <div
                                            style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px;">
                                            KEY: {{ $section->section_key }}</div>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                            @php $blockCount = $section->allBlocks->count(); @endphp
                                            @if($blockCount > 0)
                                                <span class="badge" style="background: rgba(56,189,248,0.15); color: #38bdf8;">{{ $blockCount }} Blocks</span>
                                            @else
                                                <span class="badge" style="background: rgba(244,63,94,0.15); color: #fb7185;">0 Blocks</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($section->is_visible)
                                            <span class="badge badge-success">Visible</span>
                                        @else
                                            <span class="badge" style="background: rgba(255,255,255,0.06); color: var(--text-muted);">Hidden</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('admin.cms.edit_section', $section->id) }}" class="btn btn-primary btn-sm"
                                            style="padding: 7px 14px; font-size: 12.5px;">
                                            <i data-lucide="edit-3" style="width: 13px; height: 13px; margin-right: 5px;"></i> Edit Content
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    @if($sections->isEmpty())
        <div class="admin-card" style="padding: 80px 0; text-align: center;">
            <div
                style="width: 70px; height: 70px; background: rgba(244,63,94,0.15); color: #fb7185; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i data-lucide="alert-triangle" style="width: 36px; height: 36px;"></i>
            </div>
            <h3 style="font-size: 22px; margin-bottom: 10px; color: var(--text-primary);">CMS Database Empty</h3>
            <p style="color: var(--text-muted); margin-bottom: 25px;">It looks like the CMS content hasn't been seeded yet.</p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
        </div>
    @endif

@endsection

@push('styles')
    <style>
        .btn-sm {
            font-size: 13px;
            padding: 6px 12px;
        }
    </style>
@endpush
