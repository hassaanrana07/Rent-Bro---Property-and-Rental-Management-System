<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(20);

        return view('admin.newsletter.index', compact('subscribers'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        NewsletterSubscriber::findOrFail($id)->delete();

        return back()->with('success', 'Subscriber removed successfully.');
    }
}
