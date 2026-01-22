@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Contact"
                title="Let's connect for a healthier Nepal"
                subtitle="Reach out with partnerships, media inquiries, or program support questions."
            />
            @if ($hasError)
                <div class="mt-8">
                    @include('partials.fallback')
                </div>
            @endif
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="rounded-3xl border border-ink-100 bg-ink-50 p-8">
                    <h3 class="text-2xl font-semibold text-ink-900">Contact details</h3>
                    <div class="mt-6 space-y-4 text-sm text-ink-600">
                        <p>{{ $contact['address'] ?? 'Kathmandu, Nepal' }}</p>
                        <p>{{ $contact['email'] ?? 'info@penplus.org.np' }}</p>
                        <p>{{ $contact['phone'] ?? '+977-000000000' }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-ink-100 bg-white p-8">
                    <h3 class="text-2xl font-semibold text-ink-900">Send a message</h3>
                    @if (session('success'))
                        <div class="mt-4 rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-700">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form class="mt-6 space-y-4" method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">Name</label>
                            <input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-2xl border border-ink-200 px-4 py-3 text-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-2xl border border-ink-200 px-4 py-3 text-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">Phone</label>
                            <input name="phone" value="{{ old('phone') }}" class="mt-2 w-full rounded-2xl border border-ink-200 px-4 py-3 text-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">Subject</label>
                            <input name="subject" value="{{ old('subject') }}" class="mt-2 w-full rounded-2xl border border-ink-200 px-4 py-3 text-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">Message</label>
                            <textarea name="message" required rows="4" class="mt-2 w-full rounded-2xl border border-ink-200 px-4 py-3 text-sm">{{ old('message') }}</textarea>
                        </div>
                        <label class="flex items-center gap-2 text-xs text-ink-500">
                            <input type="checkbox" name="consent" value="1" class="h-4 w-4 rounded border-ink-300">
                            I agree to be contacted about this inquiry.
                        </label>
                        @if ($errors->any())
                            <div class="rounded-2xl border border-sun-200 bg-sun-50 px-4 py-3 text-sm text-sun-800">
                                Please fill out all required fields.
                            </div>
                        @endif
                        <button class="rounded-full bg-ink-900 px-6 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white">Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
