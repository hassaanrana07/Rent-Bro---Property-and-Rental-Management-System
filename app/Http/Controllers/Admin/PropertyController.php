<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::withCount('units')->with('manager');

        // 1. Sold / Not Sold / Status Filter
        if ($request->filled('sold')) {
            $soldFilter = strtolower($request->sold);
            if ($soldFilter === 'sold') {
                $query->whereRaw('LOWER(status) = ?', ['sold']);
            } elseif ($soldFilter === 'not_sold') {
                $query->whereRaw('LOWER(status) != ?', ['sold']);
            } elseif ($soldFilter === 'available') {
                $query->whereRaw('LOWER(status) = ?', ['available']);
            } elseif ($soldFilter === 'occupied') {
                $query->whereRaw('LOWER(status) = ?', ['occupied']);
            }
        }

        // 2. Manager Filter
        if ($request->filled('manager_id')) {
            $query->where('manager_id', $request->manager_id);
        }

        // 3. Location / City Filter
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // 4. Area Range Filter
        if ($request->filled('min_area')) {
            $query->where('area', '>=', (float) $request->min_area);
        }
        if ($request->filled('max_area')) {
            $query->where('area', '<=', (float) $request->max_area);
        }

        // 5. Type Filter (Buy, Rent, Lease)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 6. Category Filter (House, Apartment, Commercial Plaza, Villa, etc.)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 7. Search Keyword (Name or Address)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('locality', 'like', "%{$search}%")
                    ->orWhere('landmark', 'like', "%{$search}%");
            });
        }

        $properties = $query->latest()->get();

        // Dropdown options directly from database
        $managers = User::where('status', 'active')->orderBy('name')->get();
        $locations = Property::whereNotNull('city')->where('city', '!=', '')->distinct()->pluck('city')->sort()->values();
        $categories = Property::whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category')->sort()->values();
        $types = Property::whereNotNull('type')->where('type', '!=', '')->distinct()->pluck('type')->sort()->values();
        $totalCount = Property::count();

        return view('admin.properties.index', compact('properties', 'managers', 'locations', 'categories', 'types', 'totalCount'));
    }

    public function create()
    {
        $managers = User::where('status', 'active')->get();

        return view('admin.properties.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'property_type' => 'required|in:Residential,Commercial',
            'category' => 'required|string|max:100',
            'type' => 'required|in:Rent,Lease,Buy,Sale',
            'status' => 'required|in:available,for_rent,for_sale,leased,sold,occupied',
            'city' => 'required|string|max:100',
            'locality' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:10000',
            'price' => 'nullable|numeric|min:0|max:999999999999.99',
            'rent_price' => 'nullable|numeric|min:0|max:999999999999.99',
            'area' => 'required|numeric|min:0|max:999999999.99',
            'area_unit' => 'required|in:Marla,Kanal,Sq Ft',
            'bedrooms' => 'nullable|integer|min:0|max:100',
            'bathrooms' => 'nullable|integer|min:0|max:100',
            'kitchens' => 'nullable|integer|min:0|max:100',
            'floors' => 'nullable|integer|min:1|max:200',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|mimetypes:image/jpeg,image/png,image/webp,image/gif|max:3072',
            'image_url' => 'nullable|url',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|mimetypes:image/jpeg,image/png,image/webp,image/gif|max:3072',
            'gallery_urls.*' => 'nullable|url',
            'document' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:10240',
        ]);

        $data = $request->only([
            'name',
            'manager_id',
            'property_type',
            'category',
            'type',
            'status',
            'city',
            'locality',
            'landmark',
            'address',
            'state',
            'zip',
            'description',
            'price',
            'rent_price',
            'area',
            'area_unit',
            'bedrooms',
            'bathrooms',
            'kitchens',
            'floors',
        ]);

        // Handle Primary Image
        if ($request->hasFile('image')) {
            $imgFile = $request->file('image');
            if (! $imgFile->isValid() || @getimagesize($imgFile->getRealPath()) === false) {
                return back()->withErrors(['image' => 'The uploaded image is invalid or corrupted.'])->withInput();
            }
            $path = $imgFile->store('properties', 'public');
            $data['image'] = Storage::url($path);
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        // Handle Gallery Images (multiple uploads + multiple URLs)
        $gallery = [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if (! $file->isValid() || @getimagesize($file->getRealPath()) === false) {
                    return back()->withErrors(['gallery_files' => 'One or more gallery images are invalid or corrupted.'])->withInput();
                }
                $gPath = $file->store('properties/gallery', 'public');
                $gallery[] = Storage::url($gPath);
            }
        }
        if ($request->filled('gallery_urls')) {
            foreach ($request->gallery_urls as $url) {
                if (! empty(trim($url))) {
                    $gallery[] = trim($url);
                }
            }
        }
        $data['gallery_images'] = ! empty($gallery) ? $gallery : null;

        // Facilities Checkboxes (convert to boolean)
        $data['drawing_room'] = $request->boolean('drawing_room');
        $data['dining_room'] = $request->boolean('dining_room');
        $data['garage'] = $request->boolean('garage');
        $data['lawn'] = $request->boolean('lawn');
        $data['balcony'] = $request->boolean('balcony');
        $data['servant_quarter'] = $request->boolean('servant_quarter');

        // Optional Supporting PDF Document Pre-Validation
        if ($request->hasFile('document')) {
            $docFile = $request->file('document');
            $realMime = $docFile->getMimeType();
            $isPdfMagic = false;
            if (file_exists($docFile->getRealPath())) {
                $header = file_get_contents($docFile->getRealPath(), false, null, 0, 5);
                $isPdfMagic = ($header === '%PDF-');
            }

            if (! $docFile->isValid() || $realMime !== 'application/pdf' || ! $isPdfMagic) {
                return back()->withErrors(['document' => 'The uploaded document is corrupted or not a valid PDF file.'])->withInput();
            }
        }

        $property = Property::create($data);

        // Optional Supporting PDF Document Upload (Stored in private isolated storage outside web root)
        if ($request->hasFile('document')) {
            $docFile = $request->file('document');
            $safeFilename = Str::uuid()->toString().'.pdf';
            $cleanOriginalName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $docFile->getClientOriginalName());
            $docPath = $docFile->storeAs('documents/properties', $safeFilename, 'local');
            Document::create([
                'title' => $property->name.' Supporting Document',
                'filename' => $cleanOriginalName,
                'file_path' => $docPath,
                'file_type' => 'application/pdf',
                'file_size' => $docFile->getSize(),
                'document_type' => 'Property Document',
                'documentable_type' => Property::class,
                'documentable_id' => $property->id,
                'uploaded_by_admin_id' => auth('admin')->id(),
            ]);
        }

        AuditLog::record(
            'property_create',
            'Created estate asset: '.$property->name.' (#PRP-'.sprintf('%04d', $property->id).')',
            'Property',
            $property->id,
            null,
            $property->only(['name', 'price', 'status', 'city', 'category'])
        );

        return redirect()->route('admin.properties.index')->with('success', 'Estate created successfully.');
    }

    public function show(Property $property)
    {
        $property->load(['manager', 'sales.manager', 'latestSale.manager', 'inquiries', 'document', 'documents']);

        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $managers = User::where('status', 'active')->get();

        return view('admin.properties.edit', compact('property', 'managers'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'property_type' => 'required|in:Residential,Commercial',
            'category' => 'required|string|max:100',
            'type' => 'required|in:Rent,Lease,Buy,Sale',
            'status' => 'required|in:available,for_rent,for_sale,leased,sold,occupied',
            'city' => 'required|string|max:100',
            'locality' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:10000',
            'price' => 'nullable|numeric|min:0|max:999999999999.99',
            'rent_price' => 'nullable|numeric|min:0|max:999999999999.99',
            'area' => 'required|numeric|min:0|max:999999999.99',
            'area_unit' => 'required|in:Marla,Kanal,Sq Ft',
            'bedrooms' => 'nullable|integer|min:0|max:100',
            'bathrooms' => 'nullable|integer|min:0|max:100',
            'kitchens' => 'nullable|integer|min:0|max:100',
            'floors' => 'nullable|integer|min:1|max:200',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|mimetypes:image/jpeg,image/png,image/webp,image/gif|max:3072',
            'image_url' => 'nullable|url',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|mimetypes:image/jpeg,image/png,image/webp,image/gif|max:3072',
            'gallery_urls.*' => 'nullable|url',
            'document' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:10240',
        ]);

        $oldData = $property->only(['name', 'price', 'status', 'city', 'category', 'type']);
        $data = $request->only([
            'name',
            'manager_id',
            'property_type',
            'category',
            'type',
            'status',
            'city',
            'locality',
            'landmark',
            'address',
            'state',
            'zip',
            'description',
            'price',
            'rent_price',
            'area',
            'area_unit',
            'bedrooms',
            'bathrooms',
            'kitchens',
            'floors',
        ]);

        // Handle Primary Image Update
        if ($request->hasFile('image')) {
            $imgFile = $request->file('image');
            if (! $imgFile->isValid() || @getimagesize($imgFile->getRealPath()) === false) {
                return back()->withErrors(['image' => 'The uploaded image is invalid or corrupted.'])->withInput();
            }
            if ($property->image && ! filter_var($property->image, FILTER_VALIDATE_URL)) {
                $oldPath = str_replace('/storage/', '', $property->image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $imgFile->store('properties', 'public');
            $data['image'] = Storage::url($path);
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        // Handle Gallery Images
        $existingGallery = is_array($property->gallery_images) ? $property->gallery_images : [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if (! $file->isValid() || @getimagesize($file->getRealPath()) === false) {
                    return back()->withErrors(['gallery_files' => 'One or more gallery images are invalid or corrupted.'])->withInput();
                }
                $gPath = $file->store('properties/gallery', 'public');
                $existingGallery[] = Storage::url($gPath);
            }
        }
        if ($request->filled('gallery_urls')) {
            foreach ($request->gallery_urls as $url) {
                if (! empty(trim($url)) && ! in_array(trim($url), $existingGallery)) {
                    $existingGallery[] = trim($url);
                }
            }
        }
        $data['gallery_images'] = ! empty($existingGallery) ? array_values(array_unique($existingGallery)) : null;

        // Facilities Checkboxes
        $data['drawing_room'] = $request->boolean('drawing_room');
        $data['dining_room'] = $request->boolean('dining_room');
        $data['garage'] = $request->boolean('garage');
        $data['lawn'] = $request->boolean('lawn');
        $data['balcony'] = $request->boolean('balcony');
        $data['servant_quarter'] = $request->boolean('servant_quarter');

        // Optional Supporting PDF Document Pre-Validation
        if ($request->hasFile('document')) {
            $docFile = $request->file('document');
            $realMime = $docFile->getMimeType();
            $isPdfMagic = false;
            if (file_exists($docFile->getRealPath())) {
                $header = file_get_contents($docFile->getRealPath(), false, null, 0, 5);
                $isPdfMagic = ($header === '%PDF-');
            }

            if (! $docFile->isValid() || $realMime !== 'application/pdf' || ! $isPdfMagic) {
                return back()->withErrors(['document' => 'The uploaded document is corrupted or not a valid PDF file.'])->withInput();
            }
        }

        $property->update($data);

        // Optional Supporting PDF Document Upload (Stored in private isolated storage outside web root)
        if ($request->hasFile('document')) {
            $docFile = $request->file('document');
            $safeFilename = Str::uuid()->toString().'.pdf';
            $cleanOriginalName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $docFile->getClientOriginalName());
            $docPath = $docFile->storeAs('documents/properties', $safeFilename, 'local');
            Document::create([
                'title' => $property->name.' Supporting Document',
                'filename' => $cleanOriginalName,
                'file_path' => $docPath,
                'file_type' => 'application/pdf',
                'file_size' => $docFile->getSize(),
                'document_type' => 'Property Document',
                'documentable_type' => Property::class,
                'documentable_id' => $property->id,
                'uploaded_by_admin_id' => auth('admin')->id(),
            ]);
        }

        AuditLog::record(
            'property_update',
            'Updated estate asset: '.$property->name.' (#PRP-'.sprintf('%04d', $property->id).')',
            'Property',
            $property->id,
            $oldData,
            $property->only(['name', 'price', 'status', 'city', 'category', 'type'])
        );

        return redirect()->route('admin.properties.index')->with('success', 'Estate updated successfully.');
    }

    public function destroy(Property $property)
    {
        $oldData = $property->only(['name', 'price', 'status', 'city']);

        if ($property->image && ! filter_var($property->image, FILTER_VALIDATE_URL)) {
            $oldPath = str_replace('/storage/', '', $property->image);
            Storage::disk('public')->delete($oldPath);
        }

        $property->delete();

        AuditLog::record(
            'property_delete',
            'Deleted estate asset: '.$oldData['name'].' (#PRP-'.sprintf('%04d', $property->id).')',
            'Property',
            $property->id,
            $oldData
        );

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }
}
