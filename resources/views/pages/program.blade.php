@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Program Model"
                title="{{ $page['title'] ?? 'PEN-Plus Program Model' }}"
                subtitle="{{ $page['subtitle'] ?? 'Training, mentorship, and referral pathways aligned with UHC and SDG goals.' }}"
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
            <div class="grid gap-6">
                @forelse ($sections as $section)
                    <div class="rounded-3xl border border-ink-100 bg-white p-8">
                        <p class="text-xs uppercase tracking-[0.3em] text-ink-400">{{ $section['kicker'] ?? 'Module' }}</p>
                        <h3 class="mt-3 text-2xl font-semibold text-ink-900">{{ $section['title'] ?? '' }}</h3>
                        <div class="mt-4 rich-text">
                            {!! \App\Support\HtmlSanitizer::clean($section['content'] ?? '') !!}
                        </div>
                    </div>
                @empty
                    <div class="text-ink-500">Program content will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
