@extends('layouts.admin')

@section('title', 'CMS Manager')
@section('header', 'Content Management System')

@section('content')
    <div class="reveal">
        <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 5px;">Manage Site Content</h2>
                <p style="color: var(--gray);">Control every section and block of your website from one place.</p>
            </div>
            <div style="display: flex; gap: 15px;">
                <a href="{{ route('admin.settings.index') }}" class="btn"
                    style="background: white; border: 1px solid #ddd; color: #333; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="settings" style="width: 18px;"></i> Site Settings
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-primary"
                    style="display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="external-link" style="width: 18px;"></i> Visit Website
                </a>
            </div>
        </div>

        @php
            $pages = $sections->groupBy('page');
        @endphp

        @foreach($pages as $pageName => $pageSections)
            <div class="admin-card" style="margin-bottom: 40px; border-top: 4px solid var(--primary);">
                <div
                    style="padding: 24px; border-bottom: 1px solid #eee; background: #fafafa; display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div
                            style="width: 40px; height: 40px; border-radius: 10px; background: rgba(var(--primary-rgb), 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="file-text" style="width: 20px;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; text-transform: capitalize; font-size: 20px;">{{ $pageName }} Page</h3>
                            <p style="margin: 0; font-size: 13px; color: var(--gray);">{{ $pageSections->count() }} configurable
                                sections</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.cms.preview', $pageName) }}" target="_blank" class="btn btn-sm"
                        style="background: #f0f7ff; color: #1e40af; border: 1px solid #bfdbfe;">
                        Preview Page
                    </a>
                </div>

                <div style="padding: 0;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 300px;">Section Name</th>
                                <th>Blocks</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pageSections as $section)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700; color: var(--dark);">
                                            {{ strip_tags($section->title ?: $section->section_key) }}
                                        </div>
                                        <div
                                            style="font-size: 11px; color: var(--gray); text-transform: uppercase; letter-spacing: 0.5px;">
                                            KEY: {{ $section->section_key }}</div>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                            @php $blockCount = $section->allBlocks->count(); @endphp
                                            @if($blockCount > 0)
                                                <span class="badge" style="background: #eef2ff; color: #4338ca;">{{ $blockCount }}
                                                    Blocks</span>
                                            @else
                                                <span class="badge" style="background: #fef2f2; color: #991b1b;">0 Blocks</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($section->is_visible)
                                            <span class="badge badge-success">Visible</span>
                                        @else
                                            <span class="badge" style="background: #f3f4f6; color: #4b5563;">Hidden</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('admin.cms.edit_section', $section->id) }}" class="btn btn-primary btn-sm"
                                            style="padding: 8px 16px;">
                                            <i data-lucide="edit-3" style="width: 14px; margin-right: 5px;"></i> Edit Content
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
                style="width: 80px; height: 80px; background: #fdf2f2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i data-lucide="alert-triangle" style="width: 40px; height: 40px;"></i>
            </div>
            <h3 style="font-size: 24px; margin-bottom: 10px;">CMS Database Empty</h3>
            <p style="color: var(--gray); margin-bottom: 30px;">It looks like the CMS content hasn't been seeded yet.</p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
        </div>
    @endif

@endsection

@push('styles')
    <style>
        .badge-success {
            background: #ecfdf5;
            color: #065f46;
        }

        .btn-sm {
            font-size: 13px;
            padding: 6px 12px;
        }
    </style>
@endpush
