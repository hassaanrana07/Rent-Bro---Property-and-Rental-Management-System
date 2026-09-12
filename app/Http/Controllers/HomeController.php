<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the luxury real estate landing page.
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Display the About Us page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing! You will receive exclusive luxury estate updates.',
        ]);
    }
}
