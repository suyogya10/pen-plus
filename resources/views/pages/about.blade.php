@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="About"
                title="{{ $page['title'] ?? 'About PEN-Plus Nepal' }}"
                subtitle="{{ $page['subtitle'] ?? 'Building resilient care pathways for severe chronic NCDs.' }}"
            />
            @if ($hasError)
                <div class="mt-8">
                    @include('partials.fallback')
                </div>
            @endif
            <div class="mt-10 rich-text">
                {!! \App\Support\HtmlSanitizer::clean($page['content'] ?? '<p>PEN-Plus Nepal is a national initiative to deliver quality care for severe chronic non-communicable diseases through district hospitals and specialized referral networks.</p>') !!}
            </div>
        </div>
    </section>

    <section class="section-padding bg-ink-50">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Timeline"
                title="Milestones shaping PEN-Plus Nepal"
                subtitle=""
            />
            <div class="mt-10 space-y-6">
                @forelse ($timeline as $item)
                    <div class="rounded-3xl border border-ink-100 bg-white p-6">
                        <p class="text-xs uppercase tracking-[0.3em] text-ink-400">{{ $item['year'] ?? '' }}</p>
                        <h3 class="mt-2 text-xl font-semibold text-ink-900">{{ $item['title'] ?? 'Milestone' }}</h3>
                        <p class="mt-2 text-sm text-ink-600">{{ $item['description'] ?? '' }}</p>
                    </div>
                @empty
                    <div class="text-ink-500">Timeline updates will appear soon.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Team"
                title="Leadership and implementation partners"
                subtitle=""
            />
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($team as $member)
                    <div class="rounded-3xl border border-ink-100 bg-white p-6 text-center">
                        <div class="mx-auto h-24 w-24 overflow-hidden rounded-full bg-ink-100">
                            @if (!empty($member['photo_url']))
                                <img src="{{ $member['photo_url'] }}" alt="{{ $member['name'] ?? '' }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-ink-900">{{ $member['name'] ?? '' }}</h3>
                        <p class="text-sm text-ink-500">{{ $member['role'] ?? '' }}</p>
                        @if (!empty($member['bio']))
                            <p class="mt-3 text-sm text-ink-600">{{ $member['bio'] }}</p>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full text-ink-500">Team profiles coming soon.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
