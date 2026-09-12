@extends('layouts.admin')

@section('title', 'Edit Section')
@section('header', 'Manage Section: ' . strip_tags($section->title ?: str_replace('_', ' ', $section->section_key)))

@section('content')
    <div style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('admin.cms.index') }}" class="btn" style="background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-primary); display: inline-flex; align-items: center; gap: 6px;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
            <span>Back to CMS</span>
        </a>
        <a href="{{ route('admin.cms.preview', $section->page) }}" target="_blank" class="btn"
            style="background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.3); color: var(--primary); display: inline-flex; align-items: center; gap: 6px;">
            <i data-lucide="external-link" style="width: 16px; height: 16px;"></i>
            <span>Preview Page</span>
        </a>
    </div>

    @if(str_contains($section->section_key, 'faqs'))
        <div style="background: rgba(244,196,48,0.08); border: 1px solid rgba(244,196,48,0.25); border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; color: #f5f5f7;">
            <i data-lucide="help-circle" style="width: 20px; height: 20px; color: var(--primary); flex-shrink: 0;"></i>
            <div style="font-size: 13.5px; line-height: 1.5;">
                <strong style="color: var(--primary);">FAQ Structure:</strong> In this section, each content block's <strong>Title</strong> represents the FAQ Question, and the <strong>Description</strong> represents the comprehensive answer shown in the luxury accordion.
            </div>
        </div>
    @elseif(str_contains($section->section_key, 'terms'))
        <div style="background: rgba(59,130,246,0.08); border: 1px solid rgba(59,130,246,0.25); border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; color: #f5f5f7;">
            <i data-lucide="file-text" style="width: 20px; height: 20px; color: #60a5fa; flex-shrink: 0;"></i>
            <div style="font-size: 13.5px; line-height: 1.5;">
                <strong style="color: #60a5fa;">Legal Terms Structure:</strong> In this section, each content block's <strong>Title</strong> represents the legal clause heading (e.g. <em>1. Introduction & Acceptance</em>), and the <strong>Description</strong> contains the binding terms text.
            </div>
        </div>
    @endif

    <div class="cms-edit-grid">
        <!-- Section Meta -->
        <div class="admin-card">
            <div style="padding: 24px; border-bottom: 1px solid var(--border);">
                <h3 style="margin: 0; color: var(--text-primary);">Section Details</h3>
            </div>
            <form action="{{ route('admin.cms.update_section', $section->id) }}" method="POST" style="padding: 24px;">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Main Title</label>
                    <input type="text" name="title" value="{{ $section->title }}" class="admin-input">
                    <small style="color: var(--text-muted);">Use HTML like &lt;span class="accent-text"&gt;Text&lt;/span&gt; for highlighting.</small>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Subtitle / Description</label>
                    <textarea name="subtitle" rows="4" class="admin-input">{{ $section->subtitle }}</textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Visibility</label>
                    <select name="is_visible" class="admin-input">
                        <option value="1" {{ $section->is_visible ? 'selected' : '' }}>Visible</option>
                        <option value="0" {{ !$section->is_visible ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
            </form>
        </div>

        <!-- Section Blocks -->
        <div class="admin-card">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: var(--text-primary);">Content Blocks</h3>
                <button onclick="document.getElementById('addBlockForm').style.display='block'" class="btn btn-primary"
                    style="padding: 8px 16px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 6px;">
                    <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New Block
                </button>
            </div>

            <!-- Add Block Form (Hidden by default) -->
            <div id="addBlockForm"
                style="display: none; padding: 24px; background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border);">
                <h4 style="margin: 0 0 15px 0; color: var(--text-primary);">Add New Content Block</h4>
                <form action="{{ route('admin.cms.create_block', $section->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                        <div>
                            <label
                                style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: var(--text-primary);">Title</label>
                            <input type="text" name="title" class="admin-input" placeholder="Block Title">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: var(--text-primary);">Subtitle / Icon</label>
                            <input type="text" name="subtitle" class="admin-input" placeholder="Subtitle or Icon Name">
                        </div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: var(--text-primary);">Description</label>
                        <textarea name="content" rows="2" class="admin-input"
                            placeholder="Content description..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: var(--text-primary);">Image URL</label>
                            <input type="text" name="image" class="admin-input" placeholder="https://...">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: var(--text-primary);">Upload Image (Optional)</label>
                            <input type="file" name="image_file" class="admin-input">
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary" style="padding: 8px 20px;">Add Block</button>
                        <button type="button" onclick="document.getElementById('addBlockForm').style.display='none'"
                            class="btn" style="background: rgba(255,255,255,0.06); color: var(--text-primary); border: 1px solid var(--border); padding: 8px 20px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Image / Icon</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($section->allBlocks as $block)
                            <tr>
                                <td>
                                    <span style="font-weight: 600; color: var(--text-primary);">{{ strip_tags($block->title ?? 'Untitled') }}</span>
                                </td>
                                <td>
                                    @if($block->image)
                                        <img src="{{ $block->image }}"
                                            style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);">
                                    @elseif($block->subtitle && !str_contains($block->subtitle, ' '))
                                        <i data-lucide="{{ $block->subtitle }}"
                                            style="width: 22px; height: 22px; color: var(--primary);"></i>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 12px;">None</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $block->is_visible ? 'success' : 'danger' }}">
                                        {{ $block->is_visible ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td style="text-align: right; display: flex; justify-content: flex-end; gap: 8px;">
                                    <a href="{{ route('admin.cms.edit_block', $block->id) }}" class="btn-action">
                                        <i data-lucide="edit-3" style="width: 14px; height: 14px;"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.cms.delete_block', $block->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this block?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="background: rgba(244,63,94,0.12); color: #fb7185; border: 1px solid rgba(244,63,94,0.25);">
                                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if($section->allBlocks->isEmpty())
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No blocks found in this section. Add one to get started!
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
