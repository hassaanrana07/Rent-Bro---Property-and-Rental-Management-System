<?php

namespace App\Http\Controllers;

use App\Models\ContentSection;
use App\Models\Property;
use App\Models\Inquiry;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function propertyInquiry(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        Inquiry::create([
            'property_id' => $id,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'new'
        ]);

        return back()->with('success', 'Your inquiry has been sent successfully! Our team will contact you soon.');
    }

    private function getPageContent($page)
    {
        return ContentSection::where('page', $page)
            ->where('is_visible', true)
            ->orderBy('order')
            ->with([
                'blocks' => function ($q) {
                    $q->where('is_visible', true)->orderBy('order');
                }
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

        // We might also want to fetch featured properties for the homepage
        $featuredProperties = Property::with('units')->latest()->take(3)->get();
        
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($request->all());

        return back()->with('success', 'Thank you for contacting us! We will get back to you shortly.');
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

        // Filter by Category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search by keyword (name, city, or zip)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('zip', 'like', '%' . $search . '%');
            });
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('city', 'like', '%' . $request->location . '%');
        }

        // Filter by type (Property type: Rent/Buy/Lease)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by budget (max rent amount)
        if ($request->filled('budget')) {
            $query->whereHas('units', function ($q) use ($request) {
                $q->where('rent_amount', '<=', $request->budget);
            });
        }

        $properties = $query->with('units')->latest()->paginate(12)->withQueryString();

        return view('properties', compact('cms', 'properties'));
    }

    public function propertyDetails($id)
    {
        $property = Property::with(['units', 'manager'])->findOrFail($id);

        // Ensure we load a simple view, not cms necessarily, but if we had cms for details...
        // Usually details are data-driven.

        return view('property-details', compact('property'));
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
        
        \App\Models\Purchase::create([
            'user_id' => auth()->id(),
            'property_id' => $id,
            'amount' => $property->units->min('rent_amount') ?? 0,
            'payment_status' => 'completed',
            'transaction_id' => 'TRX-' . strtoupper(uniqid())
        ]);

        return redirect()->route('profile')->with('success', 'Congratulations! You have successfully purchased ' . $property->name . '. You can now download the summary from your dashboard.');
    }

    public function security()
    {
        return view('support.security', ['cms' => $this->getPageContent('security')]);
    }
}
