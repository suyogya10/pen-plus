<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Services\DirectusClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show(DirectusClient $directus)
    {
        $contactResponse = $directus->getSingleton('contact');
        $contact = $contactResponse['data'] ?? [];

        return view('pages.contact', [
            'contact' => $contact,
            'hasError' => $contactResponse['error'] ?? false,
            'meta' => [
                'title' => 'Contact',
                'description' => 'Reach out to the PEN-Plus Nepal team.',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
            'consent' => ['nullable', 'boolean'],
        ]);

        ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'consent' => (bool) ($validated['consent'] ?? false),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        return back()->with('success', 'Thanks for reaching out. We will get back to you soon.');
    }
}
