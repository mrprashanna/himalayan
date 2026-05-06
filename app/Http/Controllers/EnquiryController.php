<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    /**
     * Handle general or expedition enquiry submission.
     */
    public function submit(Request $request)
    {
        // Honeypot check
        if ($request->filled('website')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Thank you for your enquiry!']);
            }
            return back()->with('success', 'Thank you for your enquiry!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:5000',
            'type' => 'nullable|string|in:general,expedition',
            'expedition_slug' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'preferred_date' => 'nullable|string|max:255',
            'group_size' => 'nullable|string|max:50',
        ]);

        $validated['type'] = $validated['type'] ?? 'general';

        Enquiry::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you for your enquiry! We\'ll get back to you within 24 hours.']);
        }

        return back()->with('success', 'Thank you for your enquiry! We\'ll get back to you within 24 hours.');
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            ['subscribed_at' => now(), 'unsubscribed_at' => null]
        );

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you for subscribing!']);
        }

        return back()->with('newsletter_success', 'Thank you for subscribing!');
    }
}
