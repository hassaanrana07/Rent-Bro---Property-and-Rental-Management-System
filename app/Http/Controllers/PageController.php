<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\ContentSection;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Property;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function propertyInquiry(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Inquiry::create([
            'property_id' => $property->id,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return back()->with('success', 'Thank you! Your inquiry for '.$property->name.' has been received. Our luxury real estate consultant will contact you within 2 business hours.');
    }

    private function getPageContent($page)
    {
        return ContentSection::where('page', $page)
            ->where('is_visible', true)
            ->orderBy('order')
            ->with([
                'blocks' => function ($q) {
                    $q->where('is_visible', true)->orderBy('order');
                },
            ])
            ->get()
            ->keyBy('section_key');
    }

    public function home()
    {
        $cms = $this->getPageContent('home');

        // Calculate dynamic property counts for categories
        $categoryCounts = Property::groupBy('category')
            ->selectRaw('category, count(*) as total')
            ->pluck('total', 'category');

        // Fetch exactly 4 featured properties for the homepage
        $featuredProperties = Property::with('units')->latest()->take(4)->get();

        return view('home', compact('cms', 'featuredProperties', 'categoryCounts'));
    }

    public function about()
    {
        $cms = $this->getPageContent('about');

        return view('about', compact('cms'));
    }

    public function services()
    {
        $cms = $this->getPageContent('services');

        return view('services', compact('cms'));
    }

    public function contact()
    {
        $cms = $this->getPageContent('contact');

        return view('contact', compact('cms'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[\+0-9\s\-\(\)]+$/'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Keep ContactMessage for existing queries
        ContactMessage::create($request->only(['name', 'email', 'phone', 'subject', 'message']));

        // Centralize in Inquiry model so all inquiries appear in the consolidated Inquiry module
        $inquiryMessage = $request->subject
            ? 'Subject: '.$request->subject."\n\n".$request->message
            : $request->message;

        Inquiry::create([
            'property_id' => null,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $inquiryMessage,
            'status' => 'new',
        ]);

        return back()->with('success', 'Thank you for contacting us! Your inquiry has been received and our team will get back to you shortly.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:newsletter_subscribers,email',
        ]);

        NewsletterSubscriber::create(['email' => $request->email]);

        return back()->with('success', 'You have successfully subscribed to our newsletter!');
    }

    public function properties(Request $request)
    {
        $cms = $this->getPageContent('properties');

        $query = Property::query();

        // 1. Search Keyword / Name (Estate name, Locality, Landmark, City, Address, Description)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('locality', 'like', '%'.$search.'%')
                    ->orWhere('landmark', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('address', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        // 2. Property Type / Sub-type (Housing, Commercial, Flat, Apartment, House, Residential, etc.)
        $propType = $request->input('property_type');
        if ($propType && $propType !== 'all') {
            $query->where(function ($q) use ($propType) {
                $q->where('property_type', $propType)
                    ->orWhere('category', 'like', '%'.$propType.'%');
            });
        }

        // 3. Transaction Type (Rent, Lease, Sale)
        $transType = $request->input('transaction_type', $request->input('type'));
        if ($transType && $transType !== 'all') {
            if (in_array(strtolower($transType), ['sale', 'buy'])) {
                $query->whereIn('type', ['Buy', 'Sale']);
            } elseif (strtolower($transType) === 'rent') {
                $query->where('type', 'Rent');
            } elseif (strtolower($transType) === 'lease') {
                $query->where('type', 'Lease');
            }
        }

        // 4. Location (City / Locality)
        $location = $request->input('location', $request->input('city'));
        if ($location && $location !== 'all') {
            $loc = trim($location);
            $query->where(function ($q) use ($loc) {
                $q->where('city', $loc)
                    ->orWhere('locality', 'like', '%'.$loc.'%')
                    ->orWhere('landmark', 'like', '%'.$loc.'%');
            });
        }

        // 5. Manager / Agent Filter
        if ($request->filled('manager_id') && $request->manager_id !== 'all') {
            $query->where('manager_id', $request->manager_id);
        }

        // 6. Property Status Filter (Available, Sold, Occupied)
        if ($request->filled('status') && $request->status !== 'all') {
            $st = strtolower($request->status);
            if ($st === 'sold') {
                $query->whereIn('status', ['Sold', 'sold']);
            } elseif ($st === 'available') {
                $query->whereIn('status', ['Available', 'available', 'for_rent', 'for_sale']);
            } elseif ($st === 'occupied') {
                $query->whereIn('status', ['Occupied', 'occupied', 'Rented', 'rented', 'leased']);
            } else {
                $query->where('status', $st);
            }
        }

        // 7. Min Price (PKR)
        if ($request->filled('min_price')) {
            $minPrice = (float) $request->min_price;
            $query->where(function ($q) use ($minPrice) {
                $q->where(function ($sq) use ($minPrice) {
                    $sq->whereIn('type', ['Buy', 'Sale'])->where('price', '>=', $minPrice);
                })->orWhere(function ($sq) use ($minPrice) {
                    $sq->whereIn('type', ['Rent', 'Lease'])->where('rent_price', '>=', $minPrice);
                })->orWhereHas('units', function ($uq) use ($minPrice) {
                    $uq->where('rent_amount', '>=', $minPrice);
                });
            });
        }

        // 8. Max Price / Budget (PKR)
        $maxPrice = $request->input('max_price', $request->input('budget'));
        if ($maxPrice) {
            $maxVal = (float) $maxPrice;
            $query->where(function ($q) use ($maxVal) {
                $q->where(function ($sq) use ($maxVal) {
                    $sq->whereIn('type', ['Buy', 'Sale'])->where('price', '<=', $maxVal);
                })->orWhere(function ($sq) use ($maxVal) {
                    $sq->whereIn('type', ['Rent', 'Lease'])->where('rent_price', '<=', $maxVal);
                })->orWhereHas('units', function ($uq) use ($maxVal) {
                    $uq->where('rent_amount', '<=', $maxVal);
                });
            });
        }

        // Distinct Pakistani Cities & Locations for filter dropdowns
        $locations = Property::distinct()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->orderBy('city')
            ->pluck('city');

        $managers = User::where('status', 'active')->orderBy('name')->get();

        $propertyTypes = [
            'Residential' => 'Residential',
            'Commercial' => 'Commercial',
            'House' => 'House / Villa',
            'Apartment' => 'Flat / Apartment',
            'Penthouse' => 'Luxury Penthouse',
            'Office Spaces' => 'Commercial Office',
        ];

        $properties = $query->with('units')->latest()->paginate(9)->withQueryString();

        return view('properties', compact('cms', 'properties', 'locations', 'propertyTypes', 'managers'));
    }

    public function propertyDetails($id)
    {
        $property = Property::with(['units', 'manager'])->findOrFail($id);

        // Fetch up to 3 related properties in the same city or category
        $relatedProperties = Property::where('id', '!=', $id)
            ->where(function ($q) use ($property) {
                $q->where('city', $property->city)
                    ->orWhere('category', $property->category);
            })
            ->latest()
            ->take(3)
            ->get();

        return view('property-details', compact('property', 'relatedProperties'));
    }

    // Support pages
    public function help()
    {
        return view('support.help', ['cms' => $this->getPageContent('help')]);
    }

    public function privacy()
    {
        return view('support.privacy', ['cms' => $this->getPageContent('privacy')]);
    }

    public function terms()
    {
        return view('support.terms', ['cms' => $this->getPageContent('terms')]);
    }

    public function faqs()
    {
        return view('support.faqs', ['cms' => $this->getPageContent('faqs')]);
    }

    public function purchaseProperty(Request $request, $id)
    {
        $property = Property::with('units')->findOrFail($id);

        if (in_array(strtolower($property->status), ['sold'])) {
            return back()->with('error', 'This property has already been sold and is no longer available for purchase.');
        }

        Purchase::create([
            'user_id' => auth()->id(),
            'property_id' => $id,
            'amount' => $property->units->min('rent_amount') ?? 0,
            'payment_status' => 'completed',
            'transaction_id' => 'TRX-'.strtoupper(uniqid()),
        ]);

        return redirect()->route('profile')->with('success', 'Congratulations! You have successfully purchased '.$property->name.'. You can now download the summary from your dashboard.');
    }

    public function security()
    {
        return view('support.security', ['cms' => $this->getPageContent('security')]);
    }
}
