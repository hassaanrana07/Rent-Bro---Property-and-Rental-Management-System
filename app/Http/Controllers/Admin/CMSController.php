<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentSection;
use App\Models\ContentBlock;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CMSController extends Controller
{
    public function index()
    {
        $sections = ContentSection::with('allBlocks')->orderBy('page')->orderBy('order')->get();
        return view('admin.cms.index', compact('sections'));
    }

    public function editSection(ContentSection $section)
    {
        $section->load('allBlocks');
        return view('admin.cms.edit_section', compact('section'));
    }

    public function updateSection(Request $request, ContentSection $section)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000',
            'is_visible' => 'required|boolean',
        ]);

        $section->update($validated);

        return redirect()->route('admin.cms.index')->with('success', 'Section updated successfully.');
    }

    public function editBlock(ContentBlock $block)
    {
        return view('admin.cms.edit_block', compact('block'));
    }

    public function updateBlock(Request $request, ContentBlock $block)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'image' => 'nullable|string|max:100000',
            'link' => 'nullable|string|max:100000',
            'is_visible' => 'required|boolean',
        ]);

        // Handle image upload if file is provided
        if ($request->hasFile('image_file')) {
            $request->validate([
                'image_file' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            $path = $request->file('image_file')->store('cms-images', 'public');
            $validated['image'] = Storage::url($path);
        }

        $block->update($validated);

        return redirect()->route('admin.cms.edit_section', $block->content_section_id)
            ->with('success', 'Block updated successfully.');
    }

    public function createBlock(Request $request, $sectionId)
    {
        $section = ContentSection::findOrFail($sectionId);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'image' => 'nullable|string|max:100000',
            'link' => 'nullable|string|max:100000',
        ]);

        // Handle image upload
        if ($request->hasFile('image_file')) {
            $request->validate([
                'image_file' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            $path = $request->file('image_file')->store('cms-images', 'public');
            $validated['image'] = Storage::url($path);
        }

        $validated['order'] = $section->allBlocks()->max('order') + 1;
        $validated['is_visible'] = true;

        $section->allBlocks()->create($validated);

        return redirect()->route('admin.cms.edit_section', $section->id)
            ->with('success', 'Block created successfully.');
    }

    public function deleteBlock(ContentBlock $block)
    {
        $sectionId = $block->content_section_id;
        $block->delete();

        return redirect()->route('admin.cms.edit_section', $sectionId)
            ->with('success', 'Block deleted successfully.');
    }

    public function reorderBlocks(Request $request, $id)
    {
        $request->validate([
            'blocks' => 'required|array',
            'blocks.*' => 'exists:content_blocks,id'
        ]);

        foreach ($request->blocks as $index => $blockId) {
            ContentBlock::where('id', $blockId)->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function preview($page)
    {
        $page = strtolower(trim($page));

        $routes = [
            'home' => 'home',
            'about' => 'about',
            'properties' => 'properties',
            'services' => 'services',
            'contact' => 'contact',
            'help' => 'help',
            'privacy' => 'privacy',
            'terms' => 'terms',
            'faqs' => 'faqs',
            'security' => 'security',
        ];

        if (array_key_exists($page, $routes)) {
            return redirect()->route($routes[$page]);
        }

        // Fallback for generic pages or unknown keys
        if (Route::has($page)) {
            return redirect()->route($page);
        }

        return redirect()->route('home')->with('info', "Preview for '$page' not found, redirecting to home.");
    }

    public function settings()
    {
        $settings = SiteSetting::all()->groupBy('group');
        return view('admin.cms.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->settings as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
