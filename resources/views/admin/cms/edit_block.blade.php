@extends('layouts.admin')

@section('title', 'Edit Block')
@section('header', 'Manage Content Block')

@section('content')
    <div class="cms-edit-grid">
        <!-- Edit Form -->
        <div class="admin-card">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: var(--text-primary);">Edit Content</h3>
                <a href="{{ route('admin.cms.edit_section', $block->content_section_id) }}" class="btn-action">
                    <i data-lucide="arrow-left"></i> Back to Section
                </a>
            </div>
            <form action="{{ route('admin.cms.update_block', $block->id) }}" method="POST" style="padding: 24px;"
                id="blockForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @php
                    $isFaq = str_contains($block->section?->section_key ?? '', 'faqs');
                    $isTerms = str_contains($block->section?->section_key ?? '', 'terms');
                @endphp

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">
                        @if($isFaq) FAQ Question @elseif($isTerms) Clause Heading &amp; Number @else Title @endif
                    </label>
                    <input type="text" name="title" value="{{ $block->title }}" class="admin-input" id="blockTitle"
                        onkeyup="updatePreview()">
                    <small style="color: var(--text-muted);">
                        @if($isFaq) The question that will appear on the accordion header. @elseif($isTerms) e.g., '1. Introduction & Acceptance' @else Main heading for this content block @endif
                    </small>
                </div>

                @if(!$isFaq && !$isTerms)
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Subtitle / Icon Name</label>
                    <input type="text" name="subtitle" value="{{ $block->subtitle }}" class="admin-input" id="blockSubtitle"
                        onkeyup="updatePreview()">
                    <small style="color: var(--text-muted);">For features, use Lucide icon name (e.g., 'shield-check'). <a
                            href="https://lucide.dev/icons/" target="_blank" style="color: var(--primary);">Browse
                            icons</a></small>
                </div>
                @endif

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">
                        @if($isFaq) FAQ Answer @elseif($isTerms) Full Clause Legal Text @else Content / Description @endif
                    </label>
                    <textarea name="content" rows="6" class="admin-input" id="blockContent"
                        onkeyup="updatePreview()">{{ $block->content }}</textarea>
                    <small style="color: var(--text-muted);">
                        @if($isFaq) The detailed answer displayed when the FAQ item is expanded. @elseif($isTerms) The full text of this legal section. @else Main text content for this block @endif
                    </small>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Image</label>

                    <!-- URL Input -->
                    <div style="margin-bottom: 10px;">
                        <span style="font-size: 13px; color: var(--text-muted);">Image URL (Optional)</span>
                        <input type="text" name="image" value="{{ $block->image }}" class="admin-input" id="blockImage"
                            onkeyup="updatePreview()" placeholder="https://...">
                    </div>

                    <!-- File Input -->
                    <div style="margin-bottom: 10px;">
                        <span style="font-size: 13px; color: var(--text-muted);">OR Upload Image</span>
                        <input type="file" name="image_file" class="admin-input" accept="image/*">
                    </div>

                    @if($block->image)
                        <div style="margin-top: 10px;">
                            <p style="margin: 0 0 5px 0; font-size: 12px; color: var(--text-muted);">Current Image:</p>
                            <img src="{{ $block->image }}"
                                style="max-height: 150px; border-radius: 8px; border: 1px solid var(--border);"
                                id="imagePreviewCurrent">
                        </div>
                    @endif
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Link / Button URL</label>
                    <input type="text" name="link" value="{{ $block->link }}" class="admin-input" id="blockLink">
                    <small style="color: var(--text-muted);">Optional link for this block (e.g., /properties or
                        https://example.com)</small>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Visibility</label>
                    <select name="is_visible" class="admin-input" id="blockVisible" onchange="updatePreview()">
                        <option value="1" {{ $block->is_visible ? 'selected' : '' }}>Visible (Show on website)</option>
                        <option value="0" {{ !$block->is_visible ? 'selected' : '' }}>Hidden (Draft mode)</option>
                    </select>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 20px; display: flex; gap: 15px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i data-lucide="save" style="width: 18px; height: 18px;"></i>
                        Save Changes
                    </button>
                    <a href="{{ route('admin.cms.edit_section', $block->content_section_id) }}" class="btn"
                        style="background: rgba(255,255,255,0.06); color: var(--text-primary); border: 1px solid var(--border);">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Live Preview (Theme-integrated, No white background) -->
        <div class="admin-card" style="position: sticky; top: 100px;">
            <div
                style="padding: 24px; border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.02);">
                <h3 style="margin: 0; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="eye" style="width: 20px; height: 20px; color: var(--primary);"></i>
                    Live Preview
                </h3>
                <p style="margin: 5px 0 0 0; color: var(--text-muted); font-size: 13.5px;">Real-time rendering of content styling</p>
            </div>
            <div style="padding: 24px;">
                <div id="livePreview"
                    style="background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border); padding: 24px; border-radius: 14px;">
                    <!-- Preview will be rendered here -->
                    <div id="previewImage" style="margin-bottom: 20px; display: none;">
                        <img src="" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border);"
                            id="previewImageTag">
                    </div>
                    <div id="previewIcon" style="margin-bottom: 15px; display: none;">
                        <i id="previewIconTag" style="width: 44px; height: 44px; color: var(--primary);"></i>
                    </div>
                    <h3 id="previewTitle"
                        style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: var(--text-primary);">
                        {{ $block->title ?: 'Block Title' }}
                    </h3>
                    <p id="previewSubtitle"
                        style="margin: 0 0 12px 0; color: var(--primary); font-size: 13.5px; font-weight: 600;">
                        {{ $block->subtitle }}
                    </p>
                    <p id="previewContent" style="margin: 0; color: var(--text-muted); line-height: 1.6; font-size: 14px;">
                        {{ $block->content ?: 'Content will appear here...' }}
                    </p>
                    <div id="previewStatus"
                        style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border); font-size: 12px;">
                        <span class="badge badge-{{ $block->is_visible ? 'success' : 'danger' }}" id="statusBadge">
                            {{ $block->is_visible ? 'VISIBLE' : 'HIDDEN' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function updatePreview() {
            const title = document.getElementById('blockTitle').value || 'Block Title';
            const subtitle = document.getElementById('blockSubtitle').value;
            const content = document.getElementById('blockContent').value || 'Content will appear here...';
            const image = document.getElementById('blockImage').value;
            const visible = document.getElementById('blockVisible').value === '1';

            // Update preview
            document.getElementById('previewTitle').textContent = title;
            document.getElementById('previewSubtitle').textContent = subtitle;
            document.getElementById('previewContent').textContent = content;

            // Handle image preview
            if (image) {
                document.getElementById('previewImage').style.display = 'block';
                document.getElementById('previewImageTag').src = image;
                document.getElementById('previewIcon').style.display = 'none';
            } else if (subtitle && !image) {
                // Try to show as icon
                document.getElementById('previewImage').style.display = 'none';
                document.getElementById('previewIcon').style.display = 'block';
                const iconTag = document.getElementById('previewIconTag');
                iconTag.setAttribute('data-lucide', subtitle);
                lucide.createIcons();
            } else {
                document.getElementById('previewImage').style.display = 'none';
                document.getElementById('previewIcon').style.display = 'none';
            }

            // Update status badge
            const statusBadge = document.getElementById('statusBadge');
            statusBadge.textContent = visible ? 'VISIBLE' : 'HIDDEN';
            statusBadge.className = visible ? 'badge badge-success' : 'badge badge-danger';
        }

        // Initialize preview on page load
        updatePreview();
    </script>
@endsection
